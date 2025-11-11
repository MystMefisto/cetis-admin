<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 


class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtener usuarios con filtros
        $query = Usuario::query();
    
        // Filtro por rol
        if (request()->has('rol') && request('rol') != '') {
            $query->where('rol', request('rol'));
        }
        
        // Filtro por estatus
        if (request()->has('estatus') && request('estatus') != '') {
            $query->where('estatus', request('estatus'));
        }
        
        // Filtro por búsqueda
        if (request()->has('search') && request('search') != '') {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('nombre_completo', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $usuarios = $query->orderBy('created_at', 'desc')->get();
        
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mostrar formulario para crear nuevo usuario
        return view('usuarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios',
            'password' => 'required|min:6',
            'rol' => 'required|in:administrador,profesor,alumno',
            'estatus' => 'required|in:activo,pendiente'
        ]);

        // Crear el usuario
        Usuario::create([
            'nombre_completo' => $request->nombre_completo,
            'email' => $request->email,
            'password' => bcrypt($request->password), // Encriptar contraseña
            'rol' => $request->rol,
            'estatus' => $request->estatus
        ]);

        // Redirigir con mensaje de éxito
        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Usuario $usuario)
    {
        // Mostrar un usuario específico
        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Usuario $usuario)
    {
        // Mostrar formulario para editar usuario
        return view('usuarios.edit', compact('usuario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Usuario $usuario)
    {
        // Validar los datos
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios,email,' . $usuario->id,
            'rol' => 'required|in:administrador,profesor,alumno',
            'estatus' => 'required|in:activo,pendiente'
        ]);

        // Actualizar el usuario
        $usuario->update([
            'nombre_completo' => $request->nombre_completo,
            'email' => $request->email,
            'rol' => $request->rol,
            'estatus' => $request->estatus
        ]);

        // Si se proporcionó nueva contraseña, actualizarla
        if ($request->password) {
            $usuario->update([
                'password' => bcrypt($request->password)
            ]);
        }

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Usuario $usuario)
    {
        // Eliminar el usuario
        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado exitosamente.');
    }
}