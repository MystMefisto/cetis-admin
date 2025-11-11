<?php

namespace App\Http\Controllers;

use App\Models\Contenido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContenidoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin')->except(['inicio', 'mision', 'vision', 'contacto']);
    }

    /**
     * MÉTODOS PÚBLICOS - Para tus rutas existentes
     */
    
    /**
     * Mostrar página de inicio (Pública)
     */
    public function inicio()
    {
        // Aquí puedes mostrar un dashboard público o página de inicio
        // Por ahora mostramos una vista simple
        return view('inicio');
    }

    /**
     * Mostrar página de Misión (Pública)
     */
    public function mision()
    {
        $mision = Contenido::where('seccion', 'mision')->first();
        return view('contenido.mision', compact('mision'));
    }

    /**
     * Mostrar página de Visión (Pública)
     */
    public function vision()
    {
        $vision = Contenido::where('seccion', 'vision')->first();
        return view('contenido.vision', compact('vision'));
    }

    /**
     * Mostrar página de Contacto (Pública)
     */
    public function contacto()
    {
        $contacto = Contenido::where('seccion', 'contacto')->first();
        return view('contenido.contacto', compact('contacto'));
    }

    /**
     * MÉTODOS DE ADMINISTRACIÓN - Nuevos
     */
    
    /**
     * Mostrar lista de contenidos para administración
     */
    public function index()
    {
        $contenidos = Contenido::all();
        return view('contenido.index', compact('contenidos'));
    }

    /**
     * Mostrar formulario para editar contenido
     */
    public function edit(Contenido $contenido)
    {
        return view('contenido.edit', compact('contenido'));
    }

    /**
     * Actualizar contenido
     */
    public function update(Request $request, Contenido $contenido)
    {
        $request->validate([
            'contenido' => 'required|string',
        ]);

        $contenido->update([
            'contenido' => $request->contenido,
            'actualizado_por' => Auth::id(),
        ]);

        return redirect()->route('contenido.index')
            ->with('success', 'Contenido actualizado exitosamente.');
    }
}