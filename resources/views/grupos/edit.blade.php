@extends('layouts.app')

@section('title', 'Editar Grupo - ' . $grupo->nombre)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('grupos.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Volver a la lista
                </a>
                <h1 class="h3 text-warning">✏️ Editar Grupo</h1>
            </div>
            <a href="{{ route('grupos.show', $grupo) }}" class="btn btn-outline-primary">
                👁️ Ver Detalle
            </a>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">📝 Editando: {{ $grupo->nombre }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('grupos.update', $grupo) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Nombre del Grupo -->
                        <div class="col-md-12 mb-3">
                            <label for="nombre" class="form-label">
                                <strong>Nombre del Grupo *</strong>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="{{ old('nombre', $grupo->nombre) }}"
                                   placeholder="Ej: 1A-Programacion, 2B-Contabilidad"
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                        </div>

                        <!-- Semestre -->
                        <div class="col-md-6 mb-3">
                            <label for="semestre" class="form-label">
                                <strong>Semestre *</strong>
                            </label>
                            <select class="form-select @error('semestre') is-invalid @enderror" 
                                    id="semestre" 
                                    name="semestre" 
                                    required>
                                <option value="">Selecciona el semestre</option>
                                @for($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}" {{ (old('semestre') ?? $grupo->semestre) == $i ? 'selected' : '' }}>
                                    {{ $i }}° Semestre
                                </option>
                                @endfor
                            </select>
                            @error('semestre')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                        </div>

                        <!-- Especialidad -->
                        <div class="col-md-6 mb-3">
                            <label for="especialidad" class="form-label">
                                <strong>Especialidad *</strong>
                            </label>
                            <select class="form-select @error('especialidad') is-invalid @enderror" 
                                    id="especialidad" 
                                    name="especialidad" 
                                    required>
                                <option value="">Selecciona la especialidad</option>
                                <option value="Programación" {{ (old('especialidad') ?? $grupo->especialidad) == 'Programación' ? 'selected' : '' }}>
                                    💻 Programación
                                </option>
                                <option value="Contabilidad" {{ (old('especialidad') ?? $grupo->especialidad) == 'Contabilidad' ? 'selected' : '' }}>
                                    📊 Contabilidad
                                </option>
                                <option value="Administración" {{ (old('especialidad') ?? $grupo->especialidad) == 'Administración' ? 'selected' : '' }}>
                                    📈 Administración
                                </option>
                                <option value="Electrónica" {{ (old('especialidad') ?? $grupo->especialidad) == 'Electrónica' ? 'selected' : '' }}>
                                    🔌 Electrónica
                                </option>
                                <option value="Mecánica" {{ (old('especialidad') ?? $grupo->especialidad) == 'Mecánica' ? 'selected' : '' }}>
                                    🔧 Mecánica
                                </option>
                            </select>
                            @error('especialidad')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                        </div>

                        <!-- Turno -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                <strong>Turno *</strong>
                            </label>
                            <div class="form-check @error('turno') is-invalid @enderror">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input class="form-check-input" type="radio" name="turno" id="matutino" 
                                               value="matutino" {{ (old('turno') ?? $grupo->turno) == 'matutino' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="matutino">
                                            🌅 Turno Matutino
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <input class="form-check-input" type="radio" name="turno" id="vespertino" 
                                               value="vespertino" {{ (old('turno') ?? $grupo->turno) == 'vespertino' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="vespertino">
                                            🌇 Turno Vespertino
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('turno')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                        </div>
                    </div>

                    <!-- Información de Auditoría -->
                    <div class="alert alert-info mt-3">
                        <small>
                            <strong>📊 Información de Auditoría:</strong><br>
                            <strong>Grupo ID:</strong> {{ $grupo->id }} | 
                            <strong>Horarios:</strong> {{ $grupo->horarios->count() }} | 
                            <strong>Creado:</strong> {{ $grupo->created_at->format('d/m/Y H:i') }} | 
                            <strong>Actualizado:</strong> {{ $grupo->updated_at->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('grupos.show', $grupo) }}" class="btn btn-secondary">
                                    ❌ Cancelar
                                </a>
                                <div>
                                    <a href="{{ route('grupos.show', $grupo) }}" class="btn btn-outline-primary me-2">
                                        👁️ Ver Detalle
                                    </a>
                                    <button type="submit" class="btn btn-warning">
                                        💾 Actualizar Grupo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Información de Horarios -->
        @if($grupo->horarios->count() > 0)
        <div class="card mt-4 border-info">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">⏰ Horarios Asociados</h6>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <strong>Este grupo tiene {{ $grupo->horarios->count() }} horarios asignados.</strong>
                </p>
                <p class="text-muted small mb-0">
                    Al editar este grupo, los horarios existentes se mantendrán asociados.
                </p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection