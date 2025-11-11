<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdministrador
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para acceder a esta página.');
        }

        // Verificar si el usuario es administrador
        $usuario = Auth::user();
        if (!$usuario->esAdministrador()) {
            return redirect()->route('inicio')->with('error', 'No tienes permisos de administrador para acceder a esta sección.');
        }

        return $next($request);
    }
}