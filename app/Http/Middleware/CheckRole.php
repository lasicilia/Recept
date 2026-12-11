<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Non authentifié.'], 401)
                : redirect()->route('login');
        }

        $userRole = $user->role instanceof \BackedEnum ? $user->role->value : $user->role;

        if (!in_array($userRole, $roles, true)) {
            abort(403, 'Accès interdit.');
        }

        return $next($request);
    }
}   