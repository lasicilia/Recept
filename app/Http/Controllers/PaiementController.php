<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Reservation;
use App\Models\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class PaiementController extends Controller
{
    // Enregistrer un nouveau versement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:tmoney,flooz,cash',
            'payment_type' => 'required|in:installment,deposit,balance,caution',
            'transaction_reference' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $reservation = Reservation::with('salle')
                ->lockForUpdate()
                ->findOrFail($validated['reservation_id']);

            abort_unless(
                Auth::user()->role === 'client'
                && $reservation->client
                && (int) $reservation->client->user_id === (int) Auth::id(),
                403,
                'Vous ne pouvez pas payer cette réservation.'
            );

            abort_unless(
                $reservation->status === 'success',
                422,
                'Le paiement est disponible après confirmation de la réservation.'
            );

            $type = $validated['payment_type'];
            $amountCents = (int) round((float) $validated['amount'] * 100);
            abort_if(
                $type === 'installment' && $reservation->installment_count === null,
                422,
                'Cette ancienne réservation n’utilise pas un échéancier par tranches.'
            );
            abort_if(
                in_array($type, ['deposit', 'balance'], true)
                    && $reservation->installment_count !== null,
                422,
                'Utilisez les tranches définies pour cette réservation.'
            );

            $paymentData = [
                'reservation_id' => $reservation->id,
                'amount' => number_format($amountCents / 100, 2, '.', ''),
                'payment_method' => $validated['payment_method'],
                'payment_type' => $type,
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'status' => 'pending',
            ];

            if ($type === 'installment') {
                $eventStartsAt = \Illuminate\Support\Carbon::parse(
                    $reservation->start_date . ' ' . $reservation->start_time
                );
                abort_if(
                    now()->greaterThan($eventStartsAt),
                    422,
                    'Les tranches doivent être payées avant le début de l’événement.'
                );

                $number = $reservation->next_installment_number;
                abort_if(
                    $number === null,
                    422,
                    'Toutes les tranches du prix de location sont déjà réglées.'
                );

                $pendingPaymentExists = $reservation->paiements()
                    ->where('payment_type', 'installment')
                    ->where('installment_number', $number)
                    ->where('status', 'pending')
                    ->exists();
                abort_if(
                    $pendingPaymentExists,
                    422,
                    'Cette tranche est déjà en attente de validation.'
                );

                $expectedCents = $reservation->installmentAmountInCents($number);
                abort_unless(
                    $amountCents === $expectedCents,
                    422,
                    'Le montant doit correspondre à la tranche prévue.'
                );

                $paymentData['installment_number'] = $number;
            } elseif ($type === 'caution') {
                abort_unless(
                    $reservation->salle->requires_caution,
                    422,
                    'Cette salle ne demande pas de caution.'
                );

                $limitCents = (int) round((float) $reservation->salle->caution_amount * 100);
                $reservedCents = (int) round((float) $reservation->paiements()
                    ->where('payment_type', 'caution')
                    ->whereIn('status', ['pending', 'success'])
                    ->sum('amount') * 100);

                abort_if(
                    $amountCents > $limitCents - $reservedCents,
                    422,
                    'Le montant dépasse la caution restante.'
                );
            } else {
                $limit = $type === 'deposit'
                    ? (float) $reservation->deposit_amount
                    : (float) ($reservation->rental_amount ?? $reservation->salle->price)
                        - (float) $reservation->deposit_amount;
                $reserved = (float) $reservation->paiements()
                    ->where('payment_type', $type)
                    ->whereIn('status', ['pending', 'success'])
                    ->sum('amount');

                abort_if(
                    $amountCents > (int) round(max(0, $limit - $reserved) * 100),
                    422,
                    'Le montant dépasse la somme restante à payer.'
                );
            }

            Paiement::create($paymentData);
        });

        return back()->with('success', 'Versement enregistré avec succès.');
    }

    // Confirmer ou refuser un paiement
    public function updateStatus(Request $request, Paiement $paiement)
    {
        $validated = $request->validate([
            'status' => 'required|in:success,failed',
        ]);

        abort_unless($paiement->status === 'pending', 422, 'Ce versement a déjà été traité.');

        $reservation = $paiement->reservation()->with('salle')->firstOrFail();
        $user = Auth::user();

        if ($user->role !== 'admin') {
            abort_unless($user->role === 'responsable', 403, 'Accès non autorisé.');
            $responsable = Responsable::where('user_id', $user->id)->first();
            abort_unless(
                $responsable
                && $reservation->salle
                && (int) $reservation->salle->responsable_id === (int) $responsable->id,
                403,
                'Vous ne pouvez pas valider le paiement d’une autre salle.'
            );
        }

        if ($validated['status'] === 'success' && $paiement->payment_type === 'installment') {
            $eventStartsAt = \Illuminate\Support\Carbon::parse(
                $reservation->start_date . ' ' . $reservation->start_time
            );
            abort_if(
                now()->greaterThan($eventStartsAt),
                422,
                'Une tranche ne peut pas être validée après le début de l’événement.'
            );

            abort_unless(
                (int) $paiement->installment_number === (int) $reservation->next_installment_number,
                422,
                'Les tranches doivent être validées dans l’ordre.'
            );
        }

        // Mettre à jour le statut du paiement
        $paiement->update([
            'status' => $validated['status'],
            'paid_at' => $validated['status'] === 'success' ? now() : null,
        ]);

        return back()->with('success', 'Statut du paiement mis à jour.');
    }

// Gérer la restitution de la caution
public function refundCaution(Request $request, Paiement $paiement)
{
    $validated = $request->validate([
        'refunded_amount' => [
            'required',
            'numeric',
            'min:0',
            'max:' . $paiement->amount,
        ],
        'refund_note' => 'nullable|string|max:1000',
    ]);

    // Vérifier qu'il s'agit d'une caution déjà payée
    if (
        $paiement->payment_type !== 'caution' ||
        $paiement->status !== 'success'
    ) {
        return back()->with('error', 'Cette caution ne peut pas être traitée.');
    }

    $amount = (float) $paiement->amount;
    $refunded = (float) $validated['refunded_amount'];

    if ($refunded == $amount) {
        $refundStatus = 'returned';
    } elseif ($refunded > 0) {
        $refundStatus = 'partial';
    } else {
        $refundStatus = 'retained';
    }

    $paiement->update([
        'refund_status' => $refundStatus,
        'refunded_amount' => $refunded,
        'refunded_at' => $refunded > 0 ? now() : null,
        'refund_note' => $validated['refund_note'] ?? null,
    ]);

    return back()->with('success', 'La caution a été traitée avec succès.');
}

}
