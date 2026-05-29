<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        if (!$user->enabled) {
            auth()->logout();
            return redirect('/login')->withErrors(['email' => 'Votre compte est désactivé.']);
        }

        if ($user->locked) {
            auth()->logout();
            return redirect('/login')->withErrors(['email' => 'Votre compte est verrouillé.']);
        }

        if (!in_array($user->role, $roles)) {
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}