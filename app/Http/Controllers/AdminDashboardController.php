<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salle;
use App\Models\Responsable;
use App\Models\Reservation;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $salles = Salle::with('responsable')->latest()->get();
        $responsables = Responsable::withCount('salles')->get();
        $reservations = Reservation::with(['salle', 'responsable'])->latest()->take(10)->get();
        $pendingResponsables = Responsable::where('status', 'pending')
            ->with(['user', 'salles.categorie'])
            ->get();

        return view('admin.dashboard', compact(
            'user',
            'salles',
            'responsables',
            'reservations',
            'pendingResponsables'
        ));
    }
}

