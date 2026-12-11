<?php

namespace App\Http\Controllers;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $client = $user->client;
        $reservations = $client
            ? $client->reservations()->with('salle')->latest()->get()
            : collect();

        $totalReservations = $reservations->count();
        $reservationsEnAttente = $reservations->where('status', 'pending')->count();
        $reservationsConfirmees = $reservations->where('status', 'success')->count();
        $reservationsRefusees = $reservations->where('status', 'failed')->count();
        $reservationsAnnulees = $reservations->where('status', 'cancelled')->count();

        return view('client.dashboard', [
            'user' => $user,
            'totalReservations' => $totalReservations,
            'reservationsEnAttente' => $reservationsEnAttente,
            'reservationsConfirmees' => $reservationsConfirmees,
            'reservationsRefusees' => $reservationsRefusees,
            'reservationsAnnulees' => $reservationsAnnulees,
            'dernieresReservations' => $reservations->take(5),

        ]);
        
    }
}