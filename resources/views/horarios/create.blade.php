@extends('layouts.app')

@section('title', 'Crear Nuevo Horario')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('horarios.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Volver a la lista
                </a>
                <h1 class="h3 text-success">➕ Crear Nuevo Horario</h1>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">⏰ Información del Nuevo Horario</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('horarios.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <!-- Grupo -->
                        <div class="col-md-6 mb-3">
                            <label for="grupo_id" class="form-label">
                                <strong>Grupo *</strong>
                            </label>
                            <select class="form-select @error('grupo_id') is-invalid @enderror" 
                                    id="grupo_id" 
                                    name="grupo_id" 
                                    required>
                                <option value="">Selecciona un grupo</option>
                                @foreach(\App\Models\Grupo::orderBy('nombre')->get() as $grupo)
                                <option value="{{ $grupo->id }}" {{ old('grupo_id') == $grupo->id ? 'selected' : '' }}>
                                    {{ $grupo->nombre }} - {{ $grupo->especialidad }} ({{ $grupo->turno }})
                                </option>
                                @endforeach
                            </select>
                            @error('grupo_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Materia -->
                        <div class="col-md-6 mb-3">
                            <label for="materia" class="form-label">
                                <strong>Materia *</strong>
                            </label>
                            <input type="text" 
                                   class="form-control @error('materia') is-invalid @enderror" 
                                   id="materia" 
                                   name="materia" 
                                   value="{{ old('materia') }}"
                                   placeholder="Ej: Programación Orientada a Objetos"
                                   required>
                            @error('materia')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                        </div>

                        <!-- Profesor -->
                        <div class="col-md-6 mb-3">
                            <label for="profesor" class="form-label">
                                <strong>Profesor *</strong>
                            </label>
                            <select class="form-select @error('profesor') is-invalid @enderror" 
                                    id="profesor" 
                                    name="profesor" 
                                    required>
                                <option value="">Selecciona un profesor</option>
                                @foreach(\App\Models\Usuario::where('rol', 'profesor')->get() as $profesor)
                                <option value="{{ $profesor->nombre_completo }}" {{ old('profesor') == $profesor->nombre_completo ? 'selected' : '' }}>
                                    {{ $profesor->nombre_completo }}
                                </option>
                                @endforeach
                                <option value="Otro" {{ old('profesor') == 'Otro' ? 'selected' : '' }}>-- Otro --</option>
                            </select>
                            @error('profesor')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                            <div id="otro-profesor-container" class="mt-2" style="display: none;">
                                <input type="text" 
                                       class="form-control" 
                                       id="otro_profesor" 
                                       name="otro_profesor" 
                                       placeholder="Escribe el nombre del profesor">
                            </div>
                        </div>

                        <!-- Día de la Semana -->
                        <div class="col-md-6 mb-3">
                            <label for="dia_semana" class="form-label">
                                <strong>Día de la Semana *</strong>
                            </label>
                            <select class="form-select @error('dia_semana') is-invalid @enderror" 
                                    id="dia_semana" 
                                    name="dia_semana" 
                                    required>
                                <option value="">Selecciona un día</option>
                                <option value="lunes" {{ old('dia_semana') == 'lunes' ? 'selected' : '' }}>📅 Lunes</option>
                                <option value="martes" {{ old('dia_semana') == 'martes' ? 'selected' : '' }}>📅 Martes</option>
                                <option value="miercoles" {{ old('dia_semana') == 'miercoles' ? 'selected' : '' }}>📅 Miércoles</option>
                                <option value="jueves" {{ old('dia_semana') == 'jueves' ? 'selected' : '' }}>📅 Jueves</option>
                                <option value="viernes" {{ old('dia_semana') == 'viernes' ? 'selected' : '' }}>📅 Viernes</option>
                            </select>
                            @error('dia_semana')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                        </div>

                        <!-- Hora de Inicio -->
                        <div class="col-md-3 mb-3">
                            <label for="hora_inicio" class="form-label">
                                <strong>Hora de Inicio *</strong>
                            </label>
                            <input type="time" 
                                   class="form-control @error('hora_inicio') is-invalid @enderror" 
                                   id="hora_inicio" 
                                   name="hora_inicio" 
                                   value="{{ old('hora_inicio') }}"
                                   required>
                            @error('hora_inicio')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                        </div>

                        <!-- Hora de Fin -->
                        <div class="col-md-3 mb-3">
                            <label for="hora_fin" class="form-label">
                                <strong>Hora de Fin *</strong>
                            </label>
                            <input type="time" 
                                   class="form-control @error('hora_fin') is-invalid @enderror" 
                                   id="hora_fin" 
                                   name="hora_fin" 
                                   value="{{ old('hora_fin') }}"
                                   required>
                            @error('hora_fin')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                        </div>

                        <!-- Aula -->
                        <div class="col-md-6 mb-3">
                            <label for="aula" class="form-label">
                                <strong>Aula/Laboratorio *</strong>
                            </label>
                            <input type="text" 
                                   class="form-control @error('aula') is-invalid @enderror" 
                                   id="aula" 
                                   name="aula" 
                                   value="{{ old('aula') }}"
                                   placeholder="Ej: Lab-101, Aula-205"
                                   required>
                            @error('aula')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                            <div class="form-text">
                                Ejemplos: Lab-101, Aula-205, Taller-3, Virtual
                            </div>
                        </div>
                    </div>

                    <!-- Validación de Horario -->
                    <div id="horario-validation" class="alert alert-warning mt-3" style="display: none;">
                        <small>
                            ⚠️ <strong>Validación:</strong> <span id="validation-message"></span>
                        </small>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('horarios.index') }}" class="btn btn-secondary">
                                    ❌ Cancelar
                                </a>
                                <button type="submit" class="btn btn-success" id="submit-btn">
                                    💾 Guardar Horario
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
                <h6 class="mb-0">💡 Información Importante</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li>📌 <strong>Horario Escolar:</strong> 7:00 AM - 9:00 PM</li>
                    <li>📌 <strong>Turno Matutino:</strong> 7:00 AM - 2:00 PM</li>
                    <li>📌 <strong>Turno Vespertino:</strong> 2:00 PM - 9:00 PM</li>
                    <li>📌 <strong>Duración Mínima:</strong> 1 hora por clase</li>
                    <li>📌 <strong>Duración Máxima:</strong> 3 horas por clase</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const profesorSelect = document.getElementById('profesor');
    const otroProfesorContainer = document.getElementById('otro-profesor-container');
    const otroProfesorInput = document.getElementById('otro_profesor');
    const horaInicioInput = document.getElementById('hora_inicio');
    const horaFinInput = document.getElementById('hora_fin');
    const validationAlert = document.getElementById('horario-validation');
    const validationMessage = document.getElementById('validation-message');
    const submitBtn = document.getElementById('submit-btn');

    // Mostrar/ocultar campo para otro profesor
    profesorSelect.addEventListener('change', function() {
        if (this.value === 'Otro') {
            otroProfesorContainer.style.display = 'block';
            otroProfesorInput.required = true;
        } else {
            otroProfesorContainer.style.display = 'none';
            otroProfesorInput.required = false;
            otroProfesorInput.value = '';
        }
    });

    // Validación de horarios
    function validarHorario() {
        const horaInicio = horaInicioInput.value;
        const horaFin = horaFinInput.value;
        
        if (!horaInicio || !horaFin) return true;

        const inicio = new Date('2000-01-01T' + horaInicio);
        const fin = new Date('2000-01-01T' + horaFin);
        const diferenciaHoras = (fin - inicio) / (1000 * 60 * 60);

        if (diferenciaHoras <= 0) {
            validationMessage.textContent = 'La hora de fin debe ser posterior a la hora de inicio.';
            validationAlert.style.display = 'block';
            submitBtn.disabled = true;
            return false;
        } else if (diferenciaHoras < 1) {
            validationMessage.textContent = 'La clase debe durar al menos 1 hora.';
            validationAlert.style.display = 'block';
            submitBtn.disabled = true;
            return false;
        } else if (diferenciaHoras > 3) {
            validationMessage.textContent = 'La clase no puede durar más de 3 horas.';
            validationAlert.style.display = 'block';
            submitBtn.disabled = true;
            return false;
        } else {
            validationAlert.style.display = 'none';
            submitBtn.disabled = false;
            return true;
        }
    }

    horaInicioInput.addEventListener('change', validarHorario);
    horaFinInput.addEventListener('change', validarHorario);

    // Inicializar validación si hay valores
    validarHorario();
});
</script>
@endsection