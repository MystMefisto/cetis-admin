@extends('layouts.app')

@section('title', 'Detalle de Grupo - ' . $grupo->nombre)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('grupos.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Volver a la lista
                </a>
                <h1 class="h3 text-primary">📚 Detalle de Grupo</h1>
            </div>
            <div class="btn-group">
                <a href="{{ route('horarios.por-grupo', $grupo) }}" class="btn btn-info">
                    ⏰ Ver Horarios
                </a>
                <a href="{{ route('grupos.edit', $grupo) }}" class="btn btn-warning">
                    ✏️ Editar
                </a>
                <a href="{{ route('grupos.index') }}" class="btn btn-secondary">
                    📋 Lista
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Información Principal -->
    <div class="col-md-8">
        <!-- Información del Grupo -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">📋 Información del Grupo</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Nombre del Grupo:</strong>
                        <h4 class="text-primary">{{ $grupo->nombre }}</h4>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Semestre:</strong>
                        <h4>
                            <span class="badge bg-success fs-6">{{ $grupo->semestre }}° Semestre</span>
                        </h4>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Especialidad:</strong>
                        <p>
                            <span class="badge bg-info fs-6">{{ $grupo->especialidad }}</span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Turno:</strong>
                        <p>
                            @if($grupo->turno == 'matutino')
                                <span class="badge bg-primary fs-6">🌅 Matutino</span>
                            @else
                                <span class="badge bg-warning fs-6">🌇 Vespertino</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Total de Horarios:</strong>
                        <p class="fs-5">{{ $grupo->horarios->count() }} clases</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Fecha de Creación:</strong>
                        <p>{{ $grupo->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Horarios del Grupo -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">⏰ Horarios del Grupo</h5>
            </div>
            <div class="card-body">
                @if($grupo->horarios->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Día</th>
                                    <th>Materia</th>
                                    <th>Profesor</th>
                                    <th>Horario</th>
                                    <th>Aula</th>
                                    <th width="100">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($grupo->horarios->sortBy(['dia_semana', 'hora_inicio']) as $horario)
                                <tr>
                                    <td>
                                        <strong>{{ ucfirst($horario->dia_semana) }}</strong>
                                    </td>
                                    <td>{{ $horario->materia }}</td>
                                    <td>{{ $horario->profesor }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - 
                                        {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                                    </td>
                                    <td>{{ $horario->aula }}</td>
                                    <td>
                                        <a href="{{ route('horarios.show', $horario) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Ver horario">
                                            👁️
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <div class="text-muted mb-3" style="font-size: 3rem;">⏰</div>
                        <h5 class="text-muted">No hay horarios asignados</h5>
                        <p class="text-muted">Este grupo no tiene horarios configurados aún.</p>
                        <a href="{{ route('horarios.create') }}" class="btn btn-success">
                            ➕ Agregar Horario
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Resumen -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="grupo-avatar bg-primary text-white mx-auto mb-3">
                    {{ substr($grupo->nombre, 0, 2) }}
                </div>
                <h5 class="card-title">{{ $grupo->nombre }}</h5>
                <p class="text-muted">{{ $grupo->especialidad }}</p>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('horarios.por-grupo', $grupo) }}" class="btn btn-outline-primary">
                        📅 Ver Horarios Completos
                    </a>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">📊 Estadísticas</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <h5 class="text-primary mb-0">{{ $grupo->horarios->count() }}</h5>
                        <small class="text-muted">Horarios</small>
                    </div>
                    <div class="col-6 mb-3">
                        <h5 class="text-success mb-0">
                            {{ $grupo->horarios->unique('dia_semana')->count() }}
                        </h5>
                        <small class="text-muted">Días con clase</small>
                    </div>
                    <div class="col-6">
                        <h5 class="text-warning mb-0">
                            {{ $grupo->horarios->unique('materia')->count() }}
                        </h5>
                        <small class="text-muted">Materias</small>
                    </div>
                    <div class="col-6">
                        <h5 class="text-info mb-0">
                            {{ $grupo->horarios->unique('profesor')->count() }}
                        </h5>
                        <small class="text-muted">Profesores</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0">⚡ Acciones Rápidas</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('horarios.create') }}?grupo_id={{ $grupo->id }}" 
                       class="btn btn-success btn-sm">
                        ➕ Agregar Horario
                    </a>
                    <a href="{{ route('grupos.edit', $grupo) }}" class="btn btn-warning btn-sm">
                        ✏️ Editar Grupo
                    </a>
                    <form action="{{ route('grupos.destroy', $grupo) }}" method="POST" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                onclick="return confirm('¿Estás seguro de eliminar el grupo {{ $grupo->nombre }}? Se eliminarán todos sus horarios.')">
                            🗑️ Eliminar Grupo
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Información del Sistema -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">ℹ️ Información del Sistema</h6>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>ID:</strong> {{ $grupo->id }}<br>
                    <strong>Creado:</strong> {{ $grupo->created_at->diffForHumans() }}<br>
                    <strong>Actualizado:</strong> {{ $grupo->updated_at->diffForHumans() }}
                </small>
            </div>
        </div>
    </div>
</div>

<style>
.grupo-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 24px;
    border: 3px solid #dee2e6;
}
</style>
@endsection