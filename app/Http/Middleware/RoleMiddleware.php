<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $user = Auth::user();
        
        // Verificar si el usuario tiene alguno de los roles permitidos
        $userRole = $user->role->name ?? null;
        
        if (!$userRole || !in_array($userRole, $roles)) {
            return response()->json([
                'error' => 'No tienes permisos para acceder a este recurso',
                'user_role' => $userRole,
                'required_roles' => $roles
            ], 403);
        }

        return $next($request);
    }
}
