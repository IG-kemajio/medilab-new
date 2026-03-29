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

        $userRole = trim(auth()->user()->role); // Trim les espaces

        // Convertir les rôles en minuscules pour la comparaison
        $rolesLower = array_map('strtolower', $roles);
        $userRoleLower = strtolower($userRole);

        if (!in_array($userRoleLower, $rolesLower)) {
            abort(403, 'Accès non autorisé. Votre rôle: ' . $userRole . ' | Rôles autorisés: ' . implode(', ', $roles));
        }

        return $next($request);
    }
}
