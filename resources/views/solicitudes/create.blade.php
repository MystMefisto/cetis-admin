@extends('layouts.app')

@section('title', 'Solicitar Ingreso - Sistema Escolar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg">
            <div class="card-header bg-success text-white text-center">
                <h2 class="mb-0">🎓 Solicitud de Ingreso</h2>
                <p class="mb-0">Formulario para nuevos alumnos</p>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    ✅ {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="alert alert-info">
                    <h6>📋 Información Importante</h6>
                    <p class="mb-0">
                        Completa este formulario para solicitar tu ingreso al sistema escolar. 
                        Tu solicitud será revisada por la administración y recibirás una respuesta por correo electrónico.
                    </p>
                </div>

                <form action="{{ route('solicitudes.store') }}" method="POST">
                    @csrf

                    <!-- Información Personal -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">👤 Información Personal</h5>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="nombre_completo" class="form-label">
                                <strong>Nombre Completo *</strong>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nombre_completo') is-invalid @enderror" 
                                   id="nombre_completo" 
                                   name="nombre_completo" 
                                   value="{{ old('nombre_completo') }}"
                                   placeholder="Ej: Juan Pérez García"
                                   required>
                            @error('nombre_completo')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <strong>Correo Electrónico *</strong>
                            </label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   placeholder="Ej: juan.perez@email.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">
                                <strong>Teléfono *</strong>
                            </label>
                            <input type="tel" 
                                   class="form-control @error('telefono') is-invalid @enderror" 
                                   id="telefono" 
                                   name="telefono" 
                                   value="{{ old('telefono') }}"
                                   placeholder="Ej: 5551234567"
                                   required>
                            @error('telefono')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Información Académica -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-success border-bottom pb-2">🎓 Información Académica</h5>
                        </div>

                        <div class="col-md-4 mb-3">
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

                        <div class="col-md-4 mb-3">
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
                            </select>
                            @error('especialidad')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="turno" class="form-label">
                                <strong>Turno *</strong>
                            </label>
                            <select class="form-select @error('turno') is-invalid @enderror" 
                                    id="turno" 
                                    name="turno" 
                                    required>
                                <option value="">Selecciona el turno</option>
                                <option value="matutino" {{ old('turno') == 'matutino' ? 'selected' : '' }}>
                                    🌅 Matutino (7:00 AM - 2:00 PM)
                                </option>
                                <option value="vespertino" {{ old('turno') == 'vespertino' ? 'selected' : '' }}>
                                    🌇 Vespertino (2:00 PM - 9:00 PM)
                                </option>
                            </select>
                            @error('turno')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Términos y Condiciones -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input @error('terminos') is-invalid @enderror" 
                                       type="checkbox" 
                                       id="terminos" 
                                       name="terminos" 
                                       required>
                                <label class="form-check-label" for="terminos">
                                    Acepto los <a href="#" data-bs-toggle="modal" data-bs-target="#terminosModal">términos y condiciones</a> 
                                    y autorizo el tratamiento de mis datos personales.
                                </label>
                                @error('terminos')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    📨 Enviar Solicitud
                                </button>
                                <a href="{{ route('inicio') }}" class="btn btn-outline-secondary">
                                    🏠 Volver al Inicio
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="card mt-4">
            <div class="card-body text-center">
                <h6>📞 ¿Necesitas ayuda?</h6>
                <p class="mb-2">
                    Contacta con nosotros en:<br>
                    <strong>📧 contacto@escuela.com</strong> | 
                    <strong>📞 (55) 1234-5678</strong>
                </p>
                <small class="text-muted">
                    Horario de atención: Lunes a Viernes de 8:00 AM a 6:00 PM
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Términos y Condiciones -->
<div class="modal fade" id="terminosModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📜 Términos y Condiciones</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>Política de Privacidad y Tratamiento de Datos</h6>
                <p>Al enviar esta solicitud, autorizas al Sistema Escolar a:</p>
                <ul>
                    <li>Recopilar y almacenar tu información personal para fines académicos</li>
                    <li>Contactarte por los medios proporcionados para informarte sobre el estatus de tu solicitud</li>
                    <li>Utilizar tu información para procesos de inscripción y registro académico</li>
                    <li>Mantener tu información de forma confidencial y segura</li>
                </ul>
                <p><strong>Tu información no será compartida con terceros sin tu consentimiento.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación de teléfono
    const telefonoInput = document.getElementById('telefono');
    telefonoInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Mostrar términos al hacer clic en el checkbox
    const terminosCheckbox = document.getElementById('terminos');
    terminosCheckbox.addEventListener('click', function() {
        if (!this.checked) {
            const modal = new bootstrap.Modal(document.getElementById('terminosModal'));
            modal.show();
        }
    });
});
</script>
@endsection