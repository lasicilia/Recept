<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SalleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ClientControllers;
use App\Http\Controllers\ResponsableController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\ResponsableDashboardController;
use App\Http\Controllers\AdminDashboardController;

use App\Models\Category;
use App\Models\Salle;


// =====================================================
// HOME
// =====================================================


Route::get('/', function (\App\Services\SalleService $salleService) {

    $salles = $salleService->getFeatured(4);
    $categories = Category::latest()->take(6)->get();

    return view('home.home', compact('salles', 'categories'));

})->name('home');


// =====================================================
// PAGES STATIQUES
// =====================================================

Route::get('/about', function () {
    return view('home.about');
})->name('about');

Route::get('/contact', function () {
    return view('home.contact');
})->name('contact');


// =====================================================
// AUTHENTIFICATION
// =====================================================

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// =====================================================
// CRUD SALLES
// =====================================================

Route::middleware(['auth', 'role:admin,responsable'])->group(function () {
    Route::get('/salle/create', [SalleController::class, 'create'])->name('salle.create');
    Route::post('/salle', [SalleController::class, 'store'])->name('salle.store');
    Route::get('/salle/{id}/edit', [SalleController::class, 'edit'])->name('salle.edit');
    Route::put('/salle/{id}', [SalleController::class, 'update'])->name('salle.update');
    Route::delete('/salle/{id}', [SalleController::class, 'destroy'])->name('salle.destroy');
});

Route::resource('salle', SalleController::class)->only(['index', 'show']);

Route::get('/inscription-responsable', [SalleController::class, 'registrationForm'])
    ->name('responsable.registration');

Route::post('/inscription-responsable', [SalleController::class, 'submitRegistration'])
    ->name('responsable.registration.submit');


// =====================================================
// CRUD CATEGORIES
// =====================================================

Route::resource('category', CategoryController::class);

// ==========================================
// ESPACES CLIENT, RESPONSABLE ET ADMINISTRATEUR
// ==========================================

Route::middleware(['auth', 'role:client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/dashboard', [ClientDashboardController::class, 'index'])
            ->name('dashboard');
    });

Route::middleware(['auth', 'role:responsable'])
    ->prefix('responsable')
    ->name('responsable.')
    ->group(function () {
        Route::get('/dashboard', [ResponsableDashboardController::class, 'index'])
            ->name('dashboard');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');
    });

// =====================================================
// CRUD RESERVATIONS
// =====================================================

Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/reservation/create', [ReservationController::class, 'create'])
        ->name('reservation.create');

    Route::post('/reservation', [ReservationController::class, 'store'])
        ->name('reservation.store');
});

Route::resource('reservation', ReservationController::class)
    ->except(['create', 'store'])
    ->middleware('auth');

// =====================================================
// CRUD CLIENTS
// =====================================================

Route::resource('client', ClientControllers::class);


// =====================================================
// CRUD RESPONSABLES
// =====================================================

Route::resource('responsable', ResponsableController::class);

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/responsable/{id}/approve', [ResponsableController::class, 'approve'])
        ->name('responsable.approve');
    Route::post('/responsable/{id}/reject', [ResponsableController::class, 'reject'])
        ->name('responsable.reject');
});

Route::middleware('auth')->group(function () {
    Route::post('/reservation/{id}/accept', [ReservationController::class, 'accept'])
        ->name('reservation.accept');

    Route::post('/reservation/{id}/refuse', [ReservationController::class, 'refuse'])
        ->name('reservation.refuse');

    Route::post('/reservation/{id}/cancel', [ReservationController::class, 'cancel'])
        ->name('reservation.cancel');
});

Route::view('/test-card', 'test-card');

    // Routes de gestion des paiements
Route::middleware(['auth', 'role:client'])->post('/paiements', [PaiementController::class, 'store'])
    ->name('paiements.store');

Route::middleware(['auth', 'role:admin,responsable'])
    ->patch('/paiements/{paiement}/statut', [PaiementController::class, 'updateStatus'])
    ->name('paiements.updateStatus');

