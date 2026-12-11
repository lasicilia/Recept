<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Client;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Connexion
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'responsable') {
                $responsable = $user->responsable;

                if (!$responsable || $responsable->status !== 'approved') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    throw ValidationException::withMessages([
                        'email' => 'Votre demande est encore en attente de validation par l’administrateur.',
                    ]);
                }
            }

            return redirect()->intended(route($this->dashboardRoute($user)));
        }

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    // Afficher le formulaire d'inscription
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Inscription
    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|string|email|max:255|unique:users,email|unique:clients,email',
            'password' => 'required|string|min:8',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $name = trim($validated['first_name'] . ' ' . $validated['last_name']);

            $user = User::create([
                'name' => $name,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'client',
            ]);

            Client::create([
                'name' => $name,
                'email' => $validated['email'],
                'user_id' => $user->id,
            ]);

            return $user;
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(route($this->dashboardRoute($user)));
    }

    // Déterminer l'espace selon le rôle
    private function dashboardRoute(User $user)
    {
        return match ($user->role) {
            'admin' => 'admin.dashboard',
            'responsable' => 'responsable.dashboard',
            default => 'client.dashboard',
        };
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
