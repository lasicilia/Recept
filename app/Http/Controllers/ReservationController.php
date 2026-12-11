<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Client;
use App\Models\Salle;
use App\Models\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    private function authorizeReservation(Reservation $reservation): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'responsable') {
            $responsable = Responsable::where('user_id', $user->id)->first();

            abort_unless(
                $responsable
                && $reservation->salle
                && (int) $reservation->salle->responsable_id === (int) $responsable->id,
                403,
                'Vous ne pouvez pas gérer les réservations des autres salles.'
            );

            return;
        }

        if ($user->role === 'client') {
            $client = $user->client;

            abort_unless(
                $client && (int) $reservation->client_id === (int) $client->id,
                403,
                'Vous ne pouvez pas gérer cette réservation.'
            );

            return;
        }

        abort(403, 'Accès non autorisé.');
    }

    private function authorizeResponsibleReservationAction(Reservation $reservation): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        abort_unless(
            $user->role === 'responsable',
            403,
            'Seuls les responsables ou les administrateurs peuvent gérer cette réservation.'
        );

        $this->authorizeReservation($reservation);
    }

    /**
     * Vérifie si une salle est déjà réservée pendant la période demandée.
     */
    protected function hasRoomConflict(array $data, ?int $ignoreReservationId = null): bool
    {
        $query = Reservation::where('salle_id', $data['salle_id'])
        ->whereIn('status', ['pending', 'success'])
             ->where(function ($query) use ($data) {
                 $query->whereDate('start_date', '<', $data['end_date'])
                     ->orWhere(function ($query) use ($data) {
                         $query->whereDate('start_date', $data['end_date'])
                             ->where('start_time', '<', $data['end_time']);
                     });
             })
             ->where(function ($query) use ($data) {
                 $query->whereDate('end_date', '>', $data['start_date'])
                     ->orWhere(function ($query) use ($data) {
                         $query->whereDate('end_date', $data['start_date'])
                             ->where('end_time', '>', $data['start_time']);
                     });
             });

        if ($ignoreReservationId !== null) {
             $query->where('id', '!=', $ignoreReservationId);
        }

        return $query->exists();
    }

    /**
     * Afficher toutes les réservations.
     */
    public function index()
    {
        $query = Reservation::with([
            'client',
            'salle',
            'responsable'
        ]);

        $user = Auth::user();

        if ($user->role === 'responsable') {
            $responsable = Responsable::where('user_id', $user->id)->first();
            $query->whereHas('salle', function ($roomQuery) use ($responsable) {
                $roomQuery->where(
                    'responsable_id',
                    $responsable ? $responsable->id : 0
                );
            });
        } elseif ($user->role === 'client') {
            $client = $user->client;
            $query->where(
                'client_id',
                $client ? $client->id : 0
            );
        }

        $reservations = $query->get();

        return view('reservation.index', compact('reservations'));
    }


    /**
     * Afficher le formulaire de création.
     */
    public function create(Request $request)
    {
        $salles = Salle::where('status', 'approved')->get();

        $salle_id = $request->get('salle_id');

        return view('reservation.create', compact('salles', 'salle_id'));
    }


    /**
     * Enregistrer une nouvelle réservation.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required',
            'end_time' => 'required',
            'salle_id' => 'required|exists:salles,id',
        ]);

        $salle = Salle::where('status', 'approved')
            ->findOrFail($data['salle_id']);

        // Si la réservation est le même jour,
        // l'heure de fin doit être après l'heure de début.
        if (
            $data['start_date'] === $data['end_date'] &&
            $data['end_time'] <= $data['start_time']
        ) {
            return back()
                ->withErrors([
                    'end_time' => 'Pour une réservation le même jour, l’heure de fin doit être après l’heure de début.'
                ])
                ->withInput();
        }

        if ($this->hasRoomConflict($data)) {
            return back()
                ->withErrors([
                    'salle_id' => 'Cette salle est déjà réservée pendant cette période.'
                ])
                ->withInput();
        }

        DB::transaction(function () use ($request, $data, $salle) {
            $user = $request->user();
            $client = $user->client;

            if (!$client) {
                $client = Client::where('email', $user->email)->first();

                if ($client && $client->user_id && (int) $client->user_id !== (int) $user->id) {
                    abort(409, 'Cette fiche client est déjà liée à un autre compte.');
                }

                if ($client) {
                    $client->update(['user_id' => $user->id]);
                } else {
                    $client = $user->client()->create([
                        'name' => $user->name,
                        'email' => $user->email,
                    ]);
                }
            }

            $data['client_id'] = $client->id;
            $data['status'] = 'pending';
            $data['responsable_id'] = $salle->responsable_id;
            $data['date'] = $data['start_date'];
            $data['rental_amount'] = $salle->price;
            $data['installment_count'] = $salle->installment_count;

            Reservation::create($data);
        });

        return redirect()
            ->route('client.dashboard')
            ->with(
                'success',
                'Votre réservation a été envoyée avec succès. Elle est maintenant en attente de validation.'
            );
    }


    /**
     * Afficher une réservation.
     */
    public function show($id)
    {
        $reservation = Reservation::with([
            'client',
            'salle',
            'responsable',
            'paiements',
        ])->findOrFail($id);

        $this->authorizeReservation($reservation);

        return view('reservation.show', compact('reservation'));
    }


    /**
     * Afficher le formulaire de modification.
     */
    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);
        $this->authorizeReservation($reservation);

        $clients = Client::all();
        $salles = Auth::user()->role === 'responsable'
            ? Salle::where(
                'responsable_id',
                Responsable::where('user_id', Auth::id())->value('id')
            )->get()
            : Salle::all();

        return view('reservation.edit', compact(
            'reservation',
            'clients',
            'salles'
        ));
    }


    /**
     * Modifier une réservation.
     */
    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $this->authorizeReservation($reservation);
        abort_if(
            $reservation->status === 'success' || $reservation->paiements()->exists(),
            422,
            'Une réservation confirmée ou déjà payée ne peut plus être modifiée.'
        );

        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required',
            'end_time' => 'required',
            'client_id' => 'required|exists:clients,id',
            'salle_id' => 'required|exists:salles,id',
        ]);
        

        // Vérification de l'heure pour une réservation le même jour.
       if (
    $data['start_date'] === $data['end_date'] &&
    $data['end_time'] <= $data['start_time']
) {
    return back()
        ->withErrors([
            'end_time' => 'L’heure de fin doit être après l’heure de début.'
        ])
        ->withInput();
}

        // Vérifier les chevauchements avec les autres réservations.
        if ($this->hasRoomConflict($data, $id)) {
            return back()
                ->withErrors([
                    'salle_id' => 'Cette salle est déjà réservée pendant cette période.'
                ])
                ->withInput();
        }

        $salle = Salle::where('status', 'approved')
            ->findOrFail($data['salle_id']);

        if (Auth::user()->role === 'responsable') {
            $responsable = Responsable::where('user_id', Auth::id())->firstOrFail();
            abort_unless(
                (int) $salle->responsable_id === (int) $responsable->id,
                403,
                'Vous ne pouvez transférer cette réservation que vers vos propres salles.'
            );
        }

        // Mettre à jour automatiquement le responsable.
        $data['responsable_id'] = $salle->responsable_id;
        $data['rental_amount'] = $salle->price;
        $data['installment_count'] = $salle->installment_count;

        // Garder la date de départ dans l'ancienne colonne "date".
        $data['date'] = $data['start_date'];

        $reservation->update($data);

        return redirect()
            ->route('reservation.index')
            ->with(
                'success',
                'Réservation mise à jour avec succès.'
            );
    }


    /**
     * Accepter une réservation.
     */
          public function accept($id)
    {
              $reservation = Reservation::findOrFail($id);
                    $this->authorizeResponsibleReservationAction($reservation);
              $reservationData = [
                  'start_date' => $reservation->start_date,
                  'end_date' => $reservation->end_date,
                  'start_time' => $reservation->start_time,
                  'end_time' => $reservation->end_time,
                  'salle_id' => $reservation->salle_id,
              ];

              if (
                  $this->hasRoomConflict($reservationData, (int) $id)
              ) {
                  return back()->with(
                      'error',
                      'Impossible de confirmer cette réservation : la salle est déjà prise par une autre réservation.'
                  );
              }

              $reservation->update(['status' => 'success']);

              return redirect()
                  ->route('reservation.show', $id)
                  ->with('success', 'Réservation acceptée avec succès.');
    }


    /**
     * Refuser une réservation.
     */
    public function refuse($id)
    {
        $reservation = Reservation::findOrFail($id);
        $this->authorizeResponsibleReservationAction($reservation);

        $reservation->update([
            'status' => 'failed'
        ]);

        return redirect()
            ->route('reservation.show', $id)
            ->with(
                'success',
                'Réservation refusée.'
            );
    }
 /**
 * Annuler une réservation.
 */
  public function cancel($id)
    {
     $reservation = Reservation::findOrFail($id);
     $this->authorizeReservation($reservation);

     if ($reservation->status !== 'pending') {
        return back()->with(
            'error',
            'Seules les réservations en attente peuvent être annulées.'
        );
     }

     $reservation->update([
        'status' => 'cancelled'
     ]);

     return redirect()
        ->route('reservation.index')
        ->with('success', 'Réservation annulée avec succès.');
   }

    /**
     * Supprimer une réservation.
     */
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $this->authorizeReservation($reservation);

        $reservation->delete();

        return redirect()
            ->route('reservation.index')
            ->with(
                'success',
                'Réservation supprimée avec succès.'
            );
    }
   
}