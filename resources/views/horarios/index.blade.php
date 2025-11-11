@extends('layouts.app')

@section('title', 'Gestión de Horarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-info">⏰ Gestión de Horarios</h1>
    
    {{-- SOLO admin y profesores pueden crear horarios --}}
    @if(auth()->user()->rol === 'administrador' || auth()->user()->rol === 'profesor')
    <a href="{{ route('horarios.create') }}" class="btn btn-info">
        ➕ Nuevo Horario
    </a>
    @endif
</div>

<!-- Estadísticas Rápidas -->
<div class="row mb-4">
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-info">
            <div class="card-body text-center py-3">
                <h4 class="text-info mb-0">{{ $horarios->count() }}</h4>
                <small class="text-muted">Total Horarios</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-primary">
            <div class="card-body text-center py-3">
                <h4 class="text-primary mb-0">{{ $horarios->unique('grupo_id')->count() }}</h4>
                <small class="text-muted">Grupos</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-success">
            <div class="card-body text-center py-3">
                <h4 class="text-success mb-0">{{ $horarios->unique('materia')->count() }}</h4>
                <small class="text-muted">Materias</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-warning">
            <div class="card-body text-center py-3">
                <h4 class="text-warning mb-0">{{ $horarios->unique('profesor')->count() }}</h4>
                <small class="text-muted">Profesores</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-danger">
            <div class="card-body text-center py-3">
                <h4 class="text-danger mb-0">{{ $horarios->unique('aula')->count() }}</h4>
                <small class="text-muted">Aulas</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-secondary">
            <div class="card-body text-center py-3">
                <h4 class="text-secondary mb-0">{{ $horarios->groupBy('dia_semana')->count() }}</h4>
                <small class="text-muted">Días</small>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="grupo_id" class="form-label">Grupo</label>
                <select name="grupo_id" id="grupo_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los grupos</option>
                    @foreach(\App\Models\Grupo::all() as $grupoOption)
                    <option value="{{ $grupoOption->id }}" {{ request('grupo_id') == $grupoOption->id ? 'selected' : '' }}>
                        {{ $grupoOption->nombre }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="dia_semana" class="form-label">Día</label>
                <select name="dia_semana" id="dia_semana" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los días</option>
                    <option value="lunes" {{ request('dia_semana') == 'lunes' ? 'selected' : '' }}>Lunes</option>
                    <option value="martes" {{ request('dia_semana') == 'martes' ? 'selected' : '' }}>Martes</option>
                    <option value="miercoles" {{ request('dia_semana') == 'miercoles' ? 'selected' : '' }}>Miércoles</option>
                    <option value="jueves" {{ request('dia_semana') == 'jueves' ? 'selected' : '' }}>Jueves</option>
                    <option value="viernes" {{ request('dia_semana') == 'viernes' ? 'selected' : '' }}>Viernes</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="profesor" class="form-label">Profesor</label>
                <select name="profesor" id="profesor" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los profesores</option>
                    @foreach($horarios->unique('profesor')->pluck('profesor') as $profesor)
                    <option value="{{ $profesor }}" {{ request('profesor') == $profesor ? 'selected' : '' }}>
                        {{ $profesor }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    @if(request()->anyFilled(['grupo_id', 'dia_semana', 'profesor']))
                    <a href="{{ route('horarios.index') }}" class="btn btn-outline-secondary">❌ Limpiar</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Horarios -->
<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">📅 Lista de Horarios</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="80">ID</th>
                        <th>Grupo</th>
                        <th>Materia</th>
                        <th>Profesor</th>
                        <th>Día</th>
                        <th>Horario</th>
                        <th>Aula</th>
                        <th width="120" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($horarios as $horario)
                    <tr>
                        <td class="fw-bold">#{{ $horario->id }}</td>
                        <td>
                            @if($horario->grupo)
                                <span class="badge bg-primary">{{ $horario->grupo->nombre }}</span>
                            @else
                                <span class="badge bg-secondary">N/A</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $horario->materia }}</strong>
                        </td>
                        <td>{{ $horario->profesor }}</td>
                        <td>
                            <span class="badge bg-{{ $horario->dia_semana == 'lunes' ? 'primary' : ($horario->dia_semana == 'viernes' ? 'success' : 'warning') }}">
                                {{ ucfirst($horario->dia_semana) }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - 
                                {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $horario->aula }}</span>
                        </td>
                        <td>
    <div class="btn-group btn-group-sm" role="group">
        <a href="{{ route('horarios.show', $horario) }}" class="btn btn-outline-primary" title="Ver">
            👁️
        </a>
        
        {{-- SOLO admin y profesores pueden editar --}}
        @if(auth()->user()->rol === 'administrador' || auth()->user()->rol === 'profesor')
        <a href="{{ route('horarios.edit', $horario) }}" class="btn btn-outline-warning" title="Editar">
            ✏️
        </a>
        @endif
        
        {{-- SOLO admin puede eliminar --}}
        @if(auth()->user()->rol === 'administrador')
        <form action="{{ route('horarios.destroy', $horario) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger" 
                    title="Eliminar"
                    onclick="return confirm('¿Estás seguro de eliminar este horario?')">
                🗑️
            </button>
        </form>
        @endif
    </div>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="text-muted">
                                <h5>No se encontraron horarios</h5>
                                <p>Intenta con otros filtros de búsqueda</p>
                                <a href="{{ route('horarios.create') }}" class="btn btn-info">
                                    ➕ Crear Primer Horario
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Mostrando {{ $horarios->count() }} horarios
            </small>
            @if($horarios->count() > 0)
            <small class="text-muted">
                Ordenados por: Grupo → Día → Hora
            </small>
            @endif
        </div>
    </div>
</div>

<!-- Botón flotante -->
@if(auth()->user()->rol === 'administrador' || auth()->user()->rol === 'profesor')
<div class="position-fixed bottom-0 end-0 m-4">
    <a href="{{ route('horarios.create') }}" class="btn btn-info btn-lg rounded-circle shadow" 
       style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
        <span style="font-size: 1.5rem;">+</span>
    </a>
</div>
@endif

<style>
.table th {
    border-top: none;
    font-weight: 600;
}
</style>
@endsection