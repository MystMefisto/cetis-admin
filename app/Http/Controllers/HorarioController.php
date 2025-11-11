<?php
// app/Http/Controllers/HorarioController.php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Grupo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 


class HorarioController extends Controller
{
    /**
     * Muestra una lista de todos los horarios
     */
    public function index()
    {
        // Obtener horarios con filtros según el rol del usuario
        $usuario = Auth::user();
        
        $query = Horario::with('grupo');
        
        // Filtro por grupo
        if (request()->has('grupo_id') && request('grupo_id') != '') {
            $query->where('grupo_id', request('grupo_id'));
        }
        
        // Filtro por día
        if (request()->has('dia_semana') && request('dia_semana') != '') {
            $query->where('dia_semana', request('dia_semana'));
        }
        
        // Filtro por profesor
        if (request()->has('profesor') && request('profesor') != '') {
            $query->where('profesor', request('profesor'));
        }
        
        // Si es profesor, filtrar solo sus horarios
        if ($usuario->esProfesor() && !$usuario->esAdministrador()) {
            $query->where('profesor', $usuario->nombre_completo);
        }
        
        $horarios = $query->orderBy('grupo_id')
                          ->orderBy('dia_semana')
                          ->orderBy('hora_inicio')
                          ->get();
        
        return view('horarios.index', compact('horarios'));
    }

    /**
     * Muestra el formulario para crear un nuevo horario
     */
    public function create()
    {
        // Pasar la lista de grupos para seleccionar
        $grupos = Grupo::all();
        return view('horarios.create', compact('grupos'));
    }

    /**
     * Guarda un nuevo horario en la base de datos
     */
    public function store(Request $request)
    {
        $request->validate([
            'grupo_id' => 'required|exists:grupos,id',
            'materia' => 'required|string|max:255',
            'profesor' => 'required|string|max:255',
            'dia_semana' => 'required|in:lunes,martes,miercoles,jueves,viernes',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'aula' => 'required|string|max:50'
        ]);

        Horario::create($request->all());

        return redirect()->route('horarios.index')
            ->with('success', 'Horario creado exitosamente.');
    }

    /**
     * Muestra un horario específico
     */
    public function show(Horario $horario)
    {
        // Cargar la información del grupo
        $horario->load('grupo');
        return view('horarios.show', compact('horario'));
    }

    /**
     * Muestra el formulario para editar un horario
     */
    public function edit(Horario $horario)
    {
        // SOLO admin y profesores pueden editar horarios
        if (auth()->user()->rol === 'alumno') {
            abort(403, 'No tienes permisos para editar horarios');
        }
        
        $grupos = Grupo::all();
        return view('horarios.edit', compact('horario', 'grupos'));
    }

    /**
     * Actualiza un horario en la base de datos
     */
    public function update(Request $request, Horario $horario)
    {
        // Validar permisos - SOLO admin y profesores
        if (auth()->user()->rol === 'alumno') {
            abort(403, 'No tienes permisos para actualizar horarios');
        }
        
        $request->validate([
            'grupo_id' => 'required|exists:grupos,id',
            'materia' => 'required|string|max:255',
            'profesor' => 'required|string|max:255',
            'dia_semana' => 'required|in:lunes,martes,miercoles,jueves,viernes',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'aula' => 'required|string|max:50'
        ]);
    
        $horario->update($request->all());
    
        return redirect()->route('horarios.index')
            ->with('success', 'Horario actualizado exitosamente.');
    }

    /**
     * Elimina un horario de la base de datos
     */
    public function destroy(Horario $horario)
    {
        // SOLO admin puede eliminar horarios
        if (auth()->user()->rol !== 'administrador') {
            abort(403, 'Solo los administradores pueden eliminar horarios');
        }
        
        $horario->delete();
    
        return redirect()->route('horarios.index')
            ->with('success', 'Horario eliminado exitosamente.');
    }

    /**
     * Muestra horarios por grupo (método adicional útil)
     */
    public function porGrupo(Grupo $grupo)
    {
        $horarios = $grupo->horarios;
        return view('horarios.por-grupo', compact('horarios', 'grupo'));
    }
}