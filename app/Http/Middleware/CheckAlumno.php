<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAlumno
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para acceder a esta página.');
        }

        $usuario = Auth::user();
        
        // Alumnos, profesores Y administradores pueden acceder (todos los usuarios logueados)
        if (!$usuario->esAlumno() && !$usuario->esProfesor() && !$usuario->esAdministrador()) {
            return redirect()->route('inicio')->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}