<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Check if the current session role matches the required route role
        if (session('role') !== $role) {
            return redirect('/')->with('error', 'Accès non autorisé.');
        }

        return $next($request);
    }
}
