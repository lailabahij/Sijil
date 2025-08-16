<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifie si l'utilisateur est authentifié et a le type "admin"
        if (Auth::check() && Auth::user()->usertype === 'admin') {
            return $next($request);
        }

        // Si l'utilisateur n'est pas admin, renvoyer une erreur 403 (accès interdit)
        abort(403, 'Accès refusé - Administrateurs uniquement.');
    }
}
