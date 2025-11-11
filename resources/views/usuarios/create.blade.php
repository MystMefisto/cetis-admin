@extends('layouts.app')

@section('title', 'Crear Nuevo Usuario')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Volver a la lista
                </a>
                <h1 class="h3 text-success">➕ Crear Nuevo Usuario</h1>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">📝 Información del Nuevo Usuario</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('usuarios.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <!-- Nombre Completo -->
                        <div class="col-md-12 mb-3">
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

                        <!-- Email -->
                        <div class="col-md-12 mb-3">
                            <label for="email" class="form-label">
                                <strong>Correo Electrónico *</strong>
                            </label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   placeholder="Ej: juan.perez@escuela.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Contraseña -->
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                <strong>Contraseña *</strong>
                            </label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Mínimo 6 caracteres"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                La contraseña debe tener al menos 6 caracteres.
                            </div>
                        </div>

                        <!-- Confirmar Contraseña -->
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">
                                <strong>Confirmar Contraseña *</strong>
                            </label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="Repite la contraseña"
                                   required>
                        </div>

                        <!-- Rol -->
                        <div class="col-md-6 mb-3">
                            <label for="rol" class="form-label">
                                <strong>Rol *</strong>
                            </label>
                            <select class="form-select @error('rol') is-invalid @enderror" 
                                    id="rol" 
                                    name="rol" 
                                    required>
                                <option value="">Selecciona un rol</option>
                                <option value="administrador" {{ old('rol') == 'administrador' ? 'selected' : '' }}>
                                    👨‍💼 Administrador
                                </option>
                                <option value="profesor" {{ old('rol') == 'profesor' ? 'selected' : '' }}>
                                    👨‍🏫 Profesor
                                </option>
                                <option value="alumno" {{ old('rol') == 'alumno' ? 'selected' : '' }}>
                                    🎓 Alumno
                                </option>
                            </select>
                            @error('rol')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Estatus -->
                        <div class="col-md-6 mb-3">
                            <label for="estatus" class="form-label">
                                <strong>Estatus *</strong>
                            </label>
                            <select class="form-select @error('estatus') is-invalid @enderror" 
                                    id="estatus" 
                                    name="estatus" 
                                    required>
                                <option value="">Selecciona un estatus</option>
                                <option value="activo" {{ old('estatus') == 'activo' ? 'selected' : '' }}>
                                    ✅ Activo
                                </option>
                                <option value="pendiente" {{ old('estatus') == 'pendiente' ? 'selected' : '' }}>
                                    ⏳ Pendiente
                                </option>
                            </select>
                            @error('estatus')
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
                                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                                    ❌ Cancelar
                                </a>
                                <button type="submit" class="btn btn-success">
                                    💾 Guardar Usuario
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
                    <li>📌 <strong>Administrador:</strong> Acceso completo al sistema</li>
                    <li>📌 <strong>Profesor:</strong> Puede publicar anuncios y ver sus horarios</li>
                    <li>📌 <strong>Alumno:</strong> Acceso limitado a información personal</li>
                    <li>📌 <strong>Activo:</strong> El usuario puede iniciar sesión inmediatamente</li>
                    <li>📌 <strong>Pendiente:</strong> El usuario necesita activación manual</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Mostrar/ocultar contraseña
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    
    // Agregar botones para mostrar/ocultar contraseña (opcional)
});
</script>
@endsection