<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // La Facade est bien là

class GestionnaireMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // On utilise Auth:: au lieu de auth() pour que l'IDE comprenne mieux
        if (Auth::check() && Auth::user()->role === 'gestionnaire') {
            return $next($request);
        }

        // Redirection si l'utilisateur n'est pas gestionnaire
        return redirect('/')->with('error', "Accès réservé au gestionnaire.");
    }

    
}