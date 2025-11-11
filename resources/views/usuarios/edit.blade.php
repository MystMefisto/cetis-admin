@extends('layouts.app')

@section('title', 'Editar Usuario - ' . $usuario->nombre_completo)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Volver a la lista
                </a>
                <h1 class="h3 text-warning">✏️ Editar Usuario</h1>
            </div>
            <a href="{{ route('usuarios.show', $usuario) }}" class="btn btn-outline-primary">
                👁️ Ver Detalle
            </a>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">📝 Editando: {{ $usuario->nombre_completo }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
                    @csrf
                    @method('PUT')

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
                                   value="{{ old('nombre_completo', $usuario->nombre_completo) }}"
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
                                   value="{{ old('email', $usuario->email) }}"
                                   placeholder="Ej: juan.perez@escuela.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Nueva Contraseña (Opcional) -->
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                <strong>Nueva Contraseña</strong>
                            </label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Dejar en blanco para no cambiar">
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Solo llena este campo si quieres cambiar la contraseña.
                            </div>
                        </div>

                        <!-- Confirmar Nueva Contraseña -->
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">
                                <strong>Confirmar Nueva Contraseña</strong>
                            </label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="Repite la nueva contraseña">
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
                                <option value="administrador" {{ (old('rol') ?? $usuario->rol) == 'administrador' ? 'selected' : '' }}>
                                    👨‍💼 Administrador
                                </option>
                                <option value="profesor" {{ (old('rol') ?? $usuario->rol) == 'profesor' ? 'selected' : '' }}>
                                    👨‍🏫 Profesor
                                </option>
                                <option value="alumno" {{ (old('rol') ?? $usuario->rol) == 'alumno' ? 'selected' : '' }}>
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
                                <option value="activo" {{ (old('estatus') ?? $usuario->estatus) == 'activo' ? 'selected' : '' }}>
                                    ✅ Activo
                                </option>
                                <option value="pendiente" {{ (old('estatus') ?? $usuario->estatus) == 'pendiente' ? 'selected' : '' }}>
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

                    <!-- Información de Auditoría -->
                    <div class="alert alert-info mt-3">
                        <small>
                            <strong>📊 Información de Auditoría:</strong><br>
                            <strong>Usuario ID:</strong> {{ $usuario->id }} | 
                            <strong>Creado:</strong> {{ $usuario->created_at->format('d/m/Y H:i') }} | 
                            <strong>Actualizado:</strong> {{ $usuario->updated_at->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('usuarios.show', $usuario) }}" class="btn btn-secondary">
                                    ❌ Cancelar
                                </a>
                                <div>
                                    <a href="{{ route('usuarios.show', $usuario) }}" class="btn btn-outline-primary me-2">
                                        👁️ Ver Detalle
                                    </a>
                                    <button type="submit" class="btn btn-warning">
                                        💾 Actualizar Usuario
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
@endsection