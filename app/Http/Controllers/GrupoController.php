<?php
// app/Http/Controllers/GrupoController.php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\Horario;
use Illuminate\Http\Request;


class GrupoController extends Controller
{
    /**
     * Muestra una lista de todos los grupos
     */
    public function index()
    {
    // Obtener grupos con sus horarios y aplicar filtros
    $query = Grupo::withCount('horarios');
    
    // Filtro por semestre
    if (request()->has('semestre') && request('semestre') != '') {
        $query->where('semestre', request('semestre'));
    }
    
    // Filtro por especialidad
    if (request()->has('especialidad') && request('especialidad') != '') {
        $query->where('especialidad', request('especialidad'));
    }
    
    // Filtro por turno
    if (request()->has('turno') && request('turno') != '') {
        $query->where('turno', request('turno'));
    }
    
    $grupos = $query->with('horarios')->orderBy('semestre')->orderBy('nombre')->get();
    
    return view('grupos.index', compact('grupos'));
    }

    /**
     * Muestra el formulario para crear un nuevo grupo
     */
    public function create()
    {
        return view('grupos.create');
    }

    /**
     * Guarda un nuevo grupo en la base de datos
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'semestre' => 'required|integer|min:1|max:6',
            'especialidad' => 'required|string|max:255',
            'turno' => 'required|in:matutino,vespertino'
        ]);

        // Crear el grupo
        Grupo::create($request->all());

        return redirect()->route('grupos.index')
            ->with('success', 'Grupo creado exitosamente.');
    }

    /**
     * Muestra un grupo específico con sus horarios
     */
    public function show(Grupo $grupo)
    {
        // Cargar los horarios del grupo
        $grupo->load('horarios');
        
        return view('grupos.show', compact('grupo'));
    }

    /**
     * Muestra el formulario para editar un grupo
     */
    public function edit(Grupo $grupo)
    {
        return view('grupos.edit', compact('grupo'));
    }

    /**
     * Actualiza un grupo en la base de datos
     */
    public function update(Request $request, Grupo $grupo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'semestre' => 'required|integer|min:1|max:6',
            'especialidad' => 'required|string|max:255',
            'turno' => 'required|in:matutino,vespertino'
        ]);

        $grupo->update($request->all());

        return redirect()->route('grupos.index')
            ->with('success', 'Grupo actualizado exitosamente.');
    }

    /**
     * Elimina un grupo de la base de datos
     */
    public function destroy(Grupo $grupo)
    {
        $grupo->delete();

        return redirect()->route('grupos.index')
            ->with('success', 'Grupo eliminado exitosamente.');
    }
}