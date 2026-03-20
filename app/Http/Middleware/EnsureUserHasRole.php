<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Si l'utilisateur n'est pas authentifié
        if (!$request->user()) {
            return redirect('login');
        }

        // Vérifier si l'utilisateur a l'un des rôles spécifiés
        if ($request->user()->hasAnyRole($roles)) {
            return $next($request);
        }

        // L'utilisateur n'a pas les droits nécessaires
        abort(403, 'Vous n\'avez pas les permissions pour accéder à cette ressource.');
    }
}
