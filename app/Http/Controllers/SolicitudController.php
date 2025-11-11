<?php
// app/Http/Controllers/SolicitudController.php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class SolicitudController extends Controller
{
    /**
     * Muestra una lista de todas las solicitudes
     */
    public function index()
    {
        // Obtener solicitudes con filtros
        $query = Solicitud::with('validador');
        
        // Filtro por estatus
        if (request()->has('estatus') && request('estatus') != '') {
            $query->where('estatus', request('estatus'));
        }
        
        // Filtro por semestre
        if (request()->has('semestre') && request('semestre') != '') {
            $query->where('semestre', request('semestre'));
        }
        
        // Filtro por especialidad
        if (request()->has('especialidad') && request('especialidad') != '') {
            $query->where('especialidad', request('especialidad'));
        }
        
        $solicitudes = $query->orderBy('estatus')->orderBy('created_at', 'desc')->get();
        
        return view('solicitudes.index', compact('solicitudes'));
    }

    /**
     * Muestra el formulario para crear una nueva solicitud
     */
    public function create()
    {
        return view('solicitudes.create');
    }

    /**
     * Guarda una nueva solicitud en la base de datos
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'email' => 'required|email',
            'telefono' => 'required|string|max:15',
            'semestre' => 'required|integer|min:1|max:6',
            'especialidad' => 'required|string|max:255',
            'turno' => 'required|in:matutino,vespertino'
        ]);

        // Crear solicitud con estatus pendiente por defecto
        Solicitud::create([
            'nombre_completo' => $request->nombre_completo,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'semestre' => $request->semestre,
            'especialidad' => $request->especialidad,
            'turno' => $request->turno,
            'estatus' => 'pendiente' // Siempre pendiente al crear
        ]);

        return redirect()->route('solicitudes.index')
            ->with('success', 'Solicitud enviada exitosamente. Estará pendiente de validación.');
    }

    /**
     * Muestra una solicitud específica
     */
    public function show($id)
    {
        // Cargar la solicitud con la relación del validador
        $solicitud = Solicitud::with('validador')->findOrFail($id);
        
        return view('solicitudes.show', compact('solicitud'));
    }

    /**
     * Aprueba una solicitud (método adicional)
     */
    public function aprobar(Solicitud $solicitud)
    {
        // Asignar el usuario autenticado como validador
        $solicitud->update([
            'estatus' => 'aprobada',
            'validado_por' => Auth::id()  // ← Esto requiere el import
        ]);

        return redirect()->route('solicitudes.index')
            ->with('success', 'Solicitud aprobada exitosamente.');
    }

    /**
     * Rechaza una solicitud (método adicional)
     */
    public function rechazar(Solicitud $solicitud)
    {
        $solicitud->update([
            'estatus' => 'rechazada',
            'validado_por' => 1 // ID del administrador
        ]);

        return redirect()->route('solicitudes.index')
            ->with('success', 'Solicitud rechazada.');
    }

    /**
     * Elimina una solicitud de la base de datos
     */
    public function destroy(Solicitud $solicitud)
    {
        $solicitud->delete();

        return redirect()->route('solicitudes.index')
            ->with('success', 'Solicitud eliminada exitosamente.');
    }
}