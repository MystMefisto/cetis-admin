@extends('layouts.app')

@section('title', 'Crear Nuevo Grupo')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('grupos.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Volver a la lista
                </a>
                <h1 class="h3 text-success">➕ Crear Nuevo Grupo</h1>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">📝 Información del Nuevo Grupo</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('grupos.store') }}" method="POST">
                    @csrf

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
                                   value="{{ old('nombre') }}"
                                   placeholder="Ej: 1A-Programacion, 2B-Contabilidad"
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Formato recomendado: [Semestre][Grupo]-[Especialidad]
                            </div>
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
                                <option value="{{ $i }}" {{ old('semestre') == $i ? 'selected' : '' }}>
                                    {{ $i }}° Semestre
                                </option>
                                @endfor
                            </select>
                            @error('semestre')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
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
                                <option value="Programación" {{ old('especialidad') == 'Programación' ? 'selected' : '' }}>
                                    💻 Programación
                                </option>
                                <option value="Contabilidad" {{ old('especialidad') == 'Contabilidad' ? 'selected' : '' }}>
                                    📊 Contabilidad
                                </option>
                                <option value="Administración" {{ old('especialidad') == 'Administración' ? 'selected' : '' }}>
                                    📈 Administración
                                </option>
                                <option value="Electrónica" {{ old('especialidad') == 'Electrónica' ? 'selected' : '' }}>
                                    🔌 Electrónica
                                </option>
                                <option value="Mecánica" {{ old('especialidad') == 'Mecánica' ? 'selected' : '' }}>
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
                                               value="matutino" {{ old('turno') == 'matutino' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="matutino">
                                            🌅 Turno Matutino
                                        </label>
                                        <div class="form-text">Horario de 7:00 AM - 2:00 PM</div>
                                    </div>
                                    <div class="col-md-6">
                                        <input class="form-check-input" type="radio" name="turno" id="vespertino" 
                                               value="vespertino" {{ old('turno') == 'vespertino' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="vespertino">
                                            🌇 Turno Vespertino
                                        </label>
                                        <div class="form-text">Horario de 2:00 PM - 9:00 PM</div>
                                    </div>
                                </div>
                            </div>
                            @error('turno')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('grupos.index') }}" class="btn btn-secondary">
                                    ❌ Cancelar
                                </a>
                                <button type="submit" class="btn btn-success">
                                    💾 Guardar Grupo
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Información de Ayuda -->
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">💡 Convenciones de Nombres</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>📝 Ejemplos válidos:</h6>
                        <ul class="list-unstyled small">
                            <li>✅ <code>1A-Programacion</code></li>
                            <li>✅ <code>2B-Contabilidad</code></li>
                            <li>✅ <code>3C-Administracion</code></li>
                            <li>✅ <code>4A-Electronica</code></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>🎯 Estructura:</h6>
                        <ul class="list-unstyled small">
                            <li><strong>Número:</strong> Semestre (1-6)</li>
                            <li><strong>Letra:</strong> Grupo (A, B, C...)</li>
                            <li><strong>Nombre:</strong> Especialidad</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-generar nombre basado en selecciones
document.addEventListener('DOMContentLoaded', function() {
    const semestreSelect = document.getElementById('semestre');
    const especialidadSelect = document.getElementById('especialidad');
    const nombreInput = document.getElementById('nombre');
    
    function generarNombreSugerido() {
        const semestre = semestreSelect.value;
        const especialidad = especialidadSelect.value;
        
        if (semestre && especialidad) {
            // Convertir especialidad a formato corto
            const especialidadCorta = especialidad.substring(0, 4).toLowerCase();
            nombreInput.placeholder = `Ej: ${semestre}A-${especialidadCorta}`;
        }
    }
    
    semestreSelect.addEventListener('change', generarNombreSugerido);
    especialidadSelect.addEventListener('change', generarNombreSugerido);
});
</script>
@endsection