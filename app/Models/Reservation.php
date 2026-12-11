<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    // Champs autorisés lors de l'enregistrement d'une réservation
    protected $fillable = [
        'date',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'status',
        'client_id',
        'salle_id',
        'responsable_id',
        'deposit_amount',
        'rental_amount',
        'installment_count',
    ];

    // Conversion automatique des données
    protected $casts = [
        'date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'deposit_amount' => 'decimal:2',
        'rental_amount' => 'decimal:2',
        'installment_count' => 'integer',
    ];

    // Une réservation appartient à un client
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // Une réservation concerne une salle
    public function salle()
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    // Une réservation est suivie par un responsable
    public function responsable()
    {
        return $this->belongsTo(Responsable::class, 'responsable_id');
    }

    // Une réservation peut avoir plusieurs paiements
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'reservation_id');
    }

    // Calculer le total des acomptes et soldes confirmés
    public function getTotalPaidAttribute()
    {
        return $this->paiements()
            ->where('status', 'success')
            ->whereIn('payment_type', ['deposit', 'balance', 'installment'])
            ->sum('amount');
    }

    // Calculer le montant total de la location restant à payer
    public function getRemainingAmountAttribute()
    {
        $total = $this->rental_amount ?? $this->salle->price ?? 0;

        return max(0, (float) $total - (float) $this->total_paid);
    }

    // Calculer le total des cautions confirmées
    public function getTotalCautionPaidAttribute()
    {
        return $this->paiements()
            ->where('status', 'success')
            ->where('payment_type', 'caution')
            ->sum('amount');
    }

    public function installmentCountForPayment(): int
    {
        return max(1, (int) ($this->installment_count ?? $this->salle->installment_count ?? 1));
    }

    public function installmentAmountInCents(int $number): int
    {
        $count = $this->installmentCountForPayment();
        if ($number < 1 || $number > $count) {
            return 0;
        }

        $total = $this->rental_amount ?? $this->salle->price ?? 0;
        $totalCents = (int) round((float) $total * 100);
        $baseCents = intdiv($totalCents, $count);
        $remainingCents = $totalCents % $count;

        return $baseCents + ($number <= $remainingCents ? 1 : 0);
    }

    public function getNextInstallmentNumberAttribute(): ?int
    {
        $total = $this->rental_amount ?? $this->salle->price ?? 0;
        if ((int) round((float) $total * 100) === 0) {
            return null;
        }

        $paidNumbers = $this->paiements()
            ->where('payment_type', 'installment')
            ->where('status', 'success')
            ->pluck('installment_number')
            ->map(fn ($number) => (int) $number)
            ->all();

        for ($number = 1; $number <= $this->installmentCountForPayment(); $number++) {
            if (!in_array($number, $paidNumbers, true)) {
                return $number;
            }
        }

        return null;
    }
}