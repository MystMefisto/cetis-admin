@extends('layouts.app')

@section('title', 'Detalle de Horario - ' . $horario->materia)

@section('content')
<div class="row">
    <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('horarios.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
            ← Volver a la lista
        </a>
        <h1 class="h3 text-primary">⏰ Detalle de Horario</h1>
    </div>
    <div class="btn-group">
        {{-- SOLO admin y profesores pueden editar --}}
        @if(auth()->user()->rol === 'admin' || auth()->user()->rol === 'profesor')
        <a href="{{ route('horarios.edit', $horario) }}" class="btn btn-warning">
            ✏️ Editar
        </a>
        @endif
        <a href="{{ route('horarios.index') }}" class="btn btn-secondary">
            📋 Lista
        </a>
    </div>
</div>
    </div>
</div>

<div class="row">
    <!-- Información Principal -->
    <div class="col-md-8">
        <!-- Información del Horario -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">📋 Información del Horario</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Materia:</strong>
                        <h4 class="text-primary">{{ $horario->materia }}</h4>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Profesor:</strong>
                        <h4 class="text-success">{{ $horario->profesor }}</h4>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Grupo:</strong>
                        <p>
                            @if($horario->grupo)
                                <span class="badge bg-info fs-6">{{ $horario->grupo->nombre }}</span>
                            @else
                                <span class="badge bg-secondary fs-6">No asignado</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Día de la Semana:</strong>
                        <p>
                            <span class="badge bg-{{ $horario->dia_semana == 'lunes' ? 'primary' : ($horario->dia_semana == 'viernes' ? 'success' : 'warning') }} fs-6">
                                {{ ucfirst($horario->dia_semana) }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Horario:</strong>
                        <p class="fs-5">
                            {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                        </p>
                        <small class="text-muted">
                            Duración: 
                            {{ \Carbon\Carbon::parse($horario->hora_inicio)->diffInHours(\Carbon\Carbon::parse($horario->hora_fin)) }} horas
                        </small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Aula/Laboratorio:</strong>
                        <p>
                            <span class="badge bg-secondary fs-6">{{ $horario->aula }}</span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Fecha de Creación:</strong>
                        <p>{{ $horario->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Última Actualización:</strong>
                        <p>{{ $horario->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información del Grupo (si está asignado) -->
        @if($horario->grupo)
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">📚 Información del Grupo</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <strong>Nombre:</strong>
                        <p>{{ $horario->grupo->nombre }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Semestre:</strong>
                        <p>
                            <span class="badge bg-success">{{ $horario->grupo->semestre }}° Semestre</span>
                        </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Especialidad:</strong>
                        <p>
                            <span class="badge bg-primary">{{ $horario->grupo->especialidad }}</span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Turno:</strong>
                        <p>
                            @if($horario->grupo->turno == 'matutino')
                                <span class="badge bg-warning">🌅 Matutino</span>
                            @else
                                <span class="badge bg-warning">🌇 Vespertino</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Total de Horarios:</strong>
                        <p>{{ $horario->grupo->horarios->count() }} clases</p>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('grupos.show', $horario->grupo) }}" class="btn btn-outline-info btn-sm">
                        👁️ Ver Grupo Completo
                    </a>
                    <a href="{{ route('horarios.por-grupo', $horario->grupo) }}" class="btn btn-outline-primary btn-sm">
                        📅 Ver Todos los Horarios del Grupo
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Resumen -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="horario-icon bg-primary text-white mx-auto mb-3">
                    ⏰
                </div>
                <h5 class="card-title">{{ $horario->materia }}</h5>
                <p class="text-muted">{{ $horario->profesor }}</p>
                
                <div class="schedule-badge mb-3">
                    <span class="badge bg-{{ $horario->dia_semana == 'lunes' ? 'primary' : ($horario->dia_semana == 'viernes' ? 'success' : 'warning') }} fs-6 p-2">
                        {{ ucfirst($horario->dia_semana) }}<br>
                        <small>{{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }}-{{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}</small>
                    </span>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('horarios.por-grupo', $horario->grupo) }}" class="btn btn-outline-primary">
                        📅 Horarios del Grupo
                    </a>
                </div>
            </div>
        </div>

        <!-- Información de Clase -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">📊 Detalles de la Clase</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <h5 class="text-primary mb-0">
                            {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }}
                        </h5>
                        <small class="text-muted">Inicio</small>
                    </div>
                    <div class="col-6 mb-3">
                        <h5 class="text-success mb-0">
                            {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                        </h5>
                        <small class="text-muted">Fin</small>
                    </div>
                    <div class="col-6">
                        <h5 class="text-warning mb-0">
                            {{ \Carbon\Carbon::parse($horario->hora_inicio)->diffInHours(\Carbon\Carbon::parse($horario->hora_fin)) }}
                        </h5>
                        <small class="text-muted">Horas</small>
                    </div>
                    <div class="col-6">
                        <h5 class="text-info mb-0">
                            {{ $horario->aula }}
                        </h5>
                        <small class="text-muted">Aula</small>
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
            {{-- SOLO admin y profesores pueden editar --}}
            @if(auth()->user()->rol === 'admin' || auth()->user()->rol === 'profesor')
            <a href="{{ route('horarios.edit', $horario) }}" class="btn btn-warning btn-sm">
                ✏️ Editar Horario
            </a>
            @endif
            
            @if($horario->grupo)
            <a href="{{ route('horarios.por-grupo', $horario->grupo) }}" class="btn btn-info btn-sm">
                📅 Ver Grupo Completo
            </a>
            @endif
            
            {{-- SOLO admin puede eliminar --}}
            @if(auth()->user()->rol === 'admin')
            <form action="{{ route('horarios.destroy', $horario) }}" method="POST" class="d-grid">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm" 
                        onclick="return confirm('¿Estás seguro de eliminar este horario?')">
                    🗑️ Eliminar Horario
                </button>
            </form>
            @endif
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
                    <strong>ID:</strong> {{ $horario->id }}<br>
                    <strong>Grupo ID:</strong> {{ $horario->grupo_id }}<br>
                    <strong>Creado:</strong> {{ $horario->created_at->diffForHumans() }}<br>
                    <strong>Actualizado:</strong> {{ $horario->updated_at->diffForHumans() }}
                </small>
            </div>
        </div>
    </div>
</div>

<style>
.horario-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 32px;
    border: 3px solid #dee2e6;
}
.schedule-badge .badge {
    font-size: 14px;
    line-height: 1.4;
}
</style>
@endsection