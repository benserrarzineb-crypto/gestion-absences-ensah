<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogConnection
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Enregistrer uniquement après un login réussi
        if ($request->isMethod('POST') && $request->is('login') && auth()->check()) {
            DB::table('connexion_logs')->insert([
                'user_id'      => auth()->id(),
                'ip_address'   => $request->ip(),
                'connected_at' => now(),
            ]);
        }

        return $response;
    }
}