<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ResponsableDashboardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'categorie_id' => 'nullable|integer|exists:categories,id',
        ]);

        $user = auth()->user();
        $responsable = $user->responsable;

        $categories = collect();
        $salles = collect();
        $reservations = collect();
        $totalSalles = 0;
        $totalReservations = 0;
        $reservationsEnAttente = 0;
        $reservationsConfirmees = 0;

        if ($responsable) {
            $categories = $responsable->salles()
                ->with('categorie')
                ->get()
                ->pluck('categorie')
                ->filter()
                ->unique('id')
                ->values();

            $salleQuery = $responsable->salles()->with('categorie')->latest();
            if (!empty($filters['categorie_id'])) {
                $salleQuery->where('categorie_id', $filters['categorie_id']);
            }
            $salles = $salleQuery->get();

            $allReservations = Reservation::whereHas('salle', function ($query) use ($responsable) {
                $query->where('responsable_id', $responsable->id);
            });

            $totalSalles = $responsable->salles()->count();
            $totalReservations = (clone $allReservations)->count();
            $reservationsEnAttente = (clone $allReservations)->where('status', 'pending')->count();
            $reservationsConfirmees = (clone $allReservations)->where('status', 'success')->count();

            $reservationQuery = Reservation::with(['client', 'salle.categorie'])
                ->whereHas('salle', function ($query) use ($responsable, $filters) {
                    $query->where('responsable_id', $responsable->id);
                    if (!empty($filters['categorie_id'])) {
                        $query->where('categorie_id', $filters['categorie_id']);
                    }
                });

            $reservations = $reservationQuery->latest()->get();
        }

        return view('responsable.dashboard', compact(
            'user',
            'categories',
            'filters',
            'salles',
            'reservations',
            'totalSalles',
            'totalReservations',
            'reservationsEnAttente',
            'reservationsConfirmees'
        ));
    }
}
