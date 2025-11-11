<?php
// app/Http/Controllers/AnuncioController.php

namespace App\Http\Controllers;

use App\Models\Anuncio;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AnuncioController extends Controller
{

    public function __construct()
{
    $this->middleware('auth');
    
    // Solo administradores Y profesores pueden acceder a estos métodos
    $this->middleware(['admin', 'profesor'])->except(['index', 'show', 'publicos']);
}
    /**
     * Muestra una lista de todos los anuncios
     */
    public function index()
    {
        // Obtener anuncios con información del creador, ordenados por fecha más reciente
        $anuncios = Anuncio::with('creador')
            ->orderBy('fecha_publicacion', 'desc')
            ->get();
        
        return view('anuncios.index', compact('anuncios'));
    }

    /**
     * Muestra solo los anuncios activos (para el público)
     */
    public function publicos()
    {
        // Solo anuncios activos y con fecha de publicación <= hoy
        $anuncios = Anuncio::with('creador')
            ->where('activo', true)
            ->where('fecha_publicacion', '<=', Carbon::now())
            ->orderBy('fecha_publicacion', 'desc')
            ->get();
        
        return view('anuncios.publicos', compact('anuncios'));
    }

    /**
     * Muestra el formulario para crear un nuevo anuncio
     */
    public function create()
    {
        return view('anuncios.create');
    }

    /**
     * Guarda un nuevo anuncio en la base de datos
     */
    public function store(Request $request)
    {
        // ✅ AGREGAR VALIDACIONES COMPLETAS
        $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            'fecha_publicacion' => 'required|date',
            'activo' => 'sometimes|boolean'
        ]);

        // Asignar el usuario autenticado como creador
        Anuncio::create([
            'titulo' => $request->titulo,
            'contenido' => $request->contenido,
            'fecha_publicacion' => $request->fecha_publicacion,
            'activo' => $request->activo ?? true,
            'creado_por' => Auth::id()
        ]);

        return redirect()->route('anuncios.index')
            ->with('success', 'Anuncio creado exitosamente.');
    }

    /**
     * Muestra un anuncio específico
     */
    public function show(Anuncio $anuncio)
    {
        $anuncio->load('creador');
        return view('anuncios.show', compact('anuncio'));
    }

    /**
     * Muestra el formulario para editar un anuncio
     */
    public function edit(Anuncio $anuncio)
    {
        return view('anuncios.edit', compact('anuncio'));
    }

    /**
     * Actualiza un anuncio en la base de datos
     */
    public function update(Request $request, Anuncio $anuncio)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            'fecha_publicacion' => 'required|date',
            'activo' => 'sometimes|boolean'
        ]);

        $anuncio->update([
            'titulo' => $request->titulo,
            'contenido' => $request->contenido,
            'fecha_publicacion' => $request->fecha_publicacion,
            'activo' => $request->activo ?? $anuncio->activo
        ]);

        return redirect()->route('anuncios.index')
            ->with('success', 'Anuncio actualizado exitosamente.');
    }

    /**
     * Activa un anuncio (método adicional)
     */
    public function activar(Anuncio $anuncio)
    {
        $anuncio->update(['activo' => true]);

        return redirect()->route('anuncios.index')
            ->with('success', 'Anuncio activado exitosamente.');
    }

    /**
     * Desactiva un anuncio (método adicional)
     */
    public function desactivar(Anuncio $anuncio)
    {
        $anuncio->update(['activo' => false]);

        return redirect()->route('anuncios.index')
            ->with('success', 'Anuncio desactivado exitosamente.');
    }

    /**
     * Elimina un anuncio de la base de datos
     */
    public function destroy(Anuncio $anuncio)
    {
        $anuncio->delete();

        return redirect()->route('anuncios.index')
            ->with('success', 'Anuncio eliminado exitosamente.');
    }

    
}