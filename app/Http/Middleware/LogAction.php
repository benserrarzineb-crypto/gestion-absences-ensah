<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogAction
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            DB::table('action_logs')->insert([
                'user_id'      => auth()->id(),
                'page_visited' => $request->path(),
                'method'       => $request->method(),
                'visited_at'   => now(),
            ]);
        }

        return $next($request);
    }
}