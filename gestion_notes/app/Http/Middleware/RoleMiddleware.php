<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Vérifier que l'utilisateur est connecté
        $user = auth()->user();
        if (!$user) {
            abort(403, 'Accès refusé. Utilisateur non authentifié.');
        }

        // Vérifier que le rôle de l'utilisateur est dans la liste autorisée
        if (!in_array($user->role, $roles)) {
            abort(403, 'Accès refusé. Rôle non autorisé.');
        }

        return $next($request);
    }
}
