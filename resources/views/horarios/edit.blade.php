@extends('layouts.app')

@section('title', 'Editar Horario - ' . $horario->materia)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('horarios.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Volver a la lista
                </a>
                <h1 class="h3 text-warning">✏️ Editar Horario</h1>
            </div>
            <a href="{{ route('horarios.show', $horario) }}" class="btn btn-outline-primary">
                👁️ Ver Detalle
            </a>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">⏰ Editando: {{ $horario->materia }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('horarios.update', $horario) }}" method="POST">
                    @csrf
                    @method('PUT')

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
                                <option value="{{ $grupo->id }}" {{ (old('grupo_id') ?? $horario->grupo_id) == $grupo->id ? 'selected' : '' }}>
                                    {{ $grupo->nombre }} - {{ $grupo->especialidad }} ({{ $grupo->turno }})
                                </option>
                                @endforeach
                            </select>
                            @error('grupo_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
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
                                   value="{{ old('materia', $horario->materia) }}"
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
                            <input type="text" 
                                   class="form-control @error('profesor') is-invalid @enderror" 
                                   id="profesor" 
                                   name="profesor" 
                                   value="{{ old('profesor', $horario->profesor) }}"
                                   placeholder="Ej: Roberto López Fernández"
                                   required>
                            @error('profesor')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror>
                            <div class="form-text">
                                Puedes seleccionar de la lista o escribir manualmente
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
                                <option value="lunes" {{ (old('dia_semana') ?? $horario->dia_semana) == 'lunes' ? 'selected' : '' }}>📅 Lunes</option>
                                <option value="martes" {{ (old('dia_semana') ?? $horario->dia_semana) == 'martes' ? 'selected' : '' }}>📅 Martes</option>
                                <option value="miercoles" {{ (old('dia_semana') ?? $horario->dia_semana) == 'miercoles' ? 'selected' : '' }}>📅 Miércoles</option>
                                <option value="jueves" {{ (old('dia_semana') ?? $horario->dia_semana) == 'jueves' ? 'selected' : '' }}>📅 Jueves</option>
                                <option value="viernes" {{ (old('dia_semana') ?? $horario->dia_semana) == 'viernes' ? 'selected' : '' }}>📅 Viernes</option>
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
                                   value="{{ old('hora_inicio', $horario->hora_inicio) }}"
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
                                   value="{{ old('hora_fin', $horario->hora_fin) }}"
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
                                   value="{{ old('aula', $horario->aula) }}"
                                   placeholder="Ej: Lab-101, Aula-205"
                                   required>
                            @error('aula')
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
                            <strong>Horario ID:</strong> {{ $horario->id }} | 
                            <strong>Grupo:</strong> {{ $horario->grupo->nombre ?? 'No asignado' }} | 
                            <strong>Creado:</strong> {{ $horario->created_at->format('d/m/Y H:i') }} | 
                            <strong>Actualizado:</strong> {{ $horario->updated_at->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('horarios.show', $horario) }}" class="btn btn-secondary">
                                    ❌ Cancelar
                                </a>
                                <div>
                                    <a href="{{ route('horarios.show', $horario) }}" class="btn btn-outline-primary me-2">
                                        👁️ Ver Detalle
                                    </a>
                                    <button type="submit" class="btn btn-warning">
                                        💾 Actualizar Horario
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Validación de horarios para edición
document.addEventListener('DOMContentLoaded', function() {
    const horaInicioInput = document.getElementById('hora_inicio');
    const horaFinInput = document.getElementById('hora_fin');

    function validarHorario() {
        const horaInicio = horaInicioInput.value;
        const horaFin = horaFinInput.value;
        
        if (!horaInicio || !horaFin) return;

        const inicio = new Date('2000-01-01T' + horaInicio);
        const fin = new Date('2000-01-01T' + horaFin);
        const diferenciaHoras = (fin - inicio) / (1000 * 60 * 60);

        if (diferenciaHoras <= 0) {
            alert('⚠️ La hora de fin debe ser posterior a la hora de inicio.');
            horaFinInput.focus();
        } else if (diferenciaHoras < 1) {
            alert('⚠️ La clase debe durar al menos 1 hora.');
            horaFinInput.focus();
        } else if (diferenciaHoras > 3) {
            alert('⚠️ La clase no puede durar más de 3 horas.');
            horaFinInput.focus();
        }
    }

    horaInicioInput.addEventListener('change', validarHorario);
    horaFinInput.addEventListener('change', validarHorario);
});
</script>
@endsection