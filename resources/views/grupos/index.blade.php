@extends('layouts.app')

@section('title', 'Gestión de Grupos - Administrador')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-success">📚 Gestión de Grupos</h1>
            <a href="{{ route('grupos.create') }}" class="btn btn-success">
                ➕ Nuevo Grupo
            </a>
        </div>
    </div>
</div>

<!-- Estadísticas Rápidas -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card border-success">
            <div class="card-body text-center py-3">
                <h4 class="text-success mb-0">{{ $grupos->count() }}</h4>
                <small class="text-muted">Total Grupos</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card border-primary">
            <div class="card-body text-center py-3">
                <h4 class="text-primary mb-0">{{ $grupos->where('turno', 'matutino')->count() }}</h4>
                <small class="text-muted">Turno Matutino</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card border-warning">
            <div class="card-body text-center py-3">
                <h4 class="text-warning mb-0">{{ $grupos->where('turno', 'vespertino')->count() }}</h4>
                <small class="text-muted">Turno Vespertino</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card border-info">
            <div class="card-body text-center py-3">
                <h4 class="text-info mb-0">{{ $grupos->unique('especialidad')->count() }}</h4>
                <small class="text-muted">Especialidades</small>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="semestre" class="form-label">Semestre</label>
                <select name="semestre" id="semestre" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los semestres</option>
                    @for($i = 1; $i <= 6; $i++)
                    <option value="{{ $i }}" {{ request('semestre') == $i ? 'selected' : '' }}>
                        {{ $i }}° Semestre
                    </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label for="especialidad" class="form-label">Especialidad</label>
                <select name="especialidad" id="especialidad" class="form-select" onchange="this.form.submit()">
                    <option value="">Todas las especialidades</option>
                    <option value="Programación" {{ request('especialidad') == 'Programación' ? 'selected' : '' }}>Programación</option>
                    <option value="Contabilidad" {{ request('especialidad') == 'Contabilidad' ? 'selected' : '' }}>Contabilidad</option>
                    <option value="Administración" {{ request('especialidad') == 'Administración' ? 'selected' : '' }}>Administración</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="turno" class="form-label">Turno</label>
                <select name="turno" id="turno" class="form-select" onchange="this.form.submit()">
                    <option value="">Ambos turnos</option>
                    <option value="matutino" {{ request('turno') == 'matutino' ? 'selected' : '' }}>Matutino</option>
                    <option value="vespertino" {{ request('turno') == 'vespertino' ? 'selected' : '' }}>Vespertino</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    @if(request()->anyFilled(['semestre', 'especialidad', 'turno']))
                    <a href="{{ route('grupos.index') }}" class="btn btn-outline-secondary">❌ Limpiar</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Grid de Grupos -->
<div class="row">
    @forelse($grupos as $grupo)
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-{{ $grupo->turno == 'matutino' ? 'primary' : 'warning' }}">
            <div class="card-header bg-{{ $grupo->turno == 'matutino' ? 'primary' : 'warning' }} text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ $grupo->nombre }}</h5>
                    <span class="badge bg-light text-dark">
                        {{ $grupo->semestre }}°
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Especialidad:</strong>
                    <span class="badge bg-info">{{ $grupo->especialidad }}</span>
                </div>
                <div class="mb-3">
                    <strong>Turno:</strong>
                    @if($grupo->turno == 'matutino')
                        <span class="badge bg-primary">🌅 Matutino</span>
                    @else
                        <span class="badge bg-warning">🌇 Vespertino</span>
                    @endif
                </div>
                <div class="mb-3">
                    <strong>Horarios:</strong>
                    <span class="badge bg-secondary">{{ $grupo->horarios->count() }} clases</span>
                </div>
                <div class="mb-2">
                    <small class="text-muted">
                        <strong>Creado:</strong> {{ $grupo->created_at->format('d/m/Y') }}
                    </small>
                </div>
            </div>
            <div class="card-footer bg-light">
                <div class="btn-group w-100" role="group">
                    <a href="{{ route('grupos.show', $grupo) }}" class="btn btn-outline-primary btn-sm">
                        👁️ Ver
                    </a>
                    <a href="{{ route('horarios.por-grupo', $grupo) }}" class="btn btn-outline-info btn-sm">
                        ⏰ Horarios
                    </a>
                    <a href="{{ route('grupos.edit', $grupo) }}" class="btn btn-outline-warning btn-sm">
                        ✏️ Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <div class="text-muted mb-3" style="font-size: 3rem;">📚</div>
                <h5 class="text-muted">No se encontraron grupos</h5>
                <p class="text-muted">Intenta con otros filtros de búsqueda</p>
                <a href="{{ route('grupos.create') }}" class="btn btn-success">
                    ➕ Crear Primer Grupo
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>

<!-- Botón flotante -->
<div class="position-fixed bottom-0 end-0 m-4">
    <a href="{{ route('grupos.create') }}" class="btn btn-success btn-lg rounded-circle shadow" 
       style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
        <span style="font-size: 1.5rem;">+</span>
    </a>
</div>
@endsection