@extends('layouts.app')

@section('title', 'Crear Nuevo Anuncio')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('anuncios.index') }}">Anuncios</a></li>
                            <li class="breadcrumb-item active">Crear Anuncio</li>
                        </ol>
                    </nav>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="h3 mb-0">
                            <i class="fas fa-plus-circle text-primary me-2"></i>Crear Nuevo Anuncio
                        </h1>
                        <a href="{{ route('anuncios.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>
            </div>

            <!-- Formulario -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bullhorn me-2"></i>Información del Anuncio
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('anuncios.store') }}" method="POST">
                        @csrf

                        <!-- Título -->
                        <div class="mb-3">
                            <label for="titulo" class="form-label">
                                <strong>Título del Anuncio</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('titulo') is-invalid @enderror" 
                                   id="titulo" 
                                   name="titulo" 
                                   value="{{ old('titulo') }}" 
                                   placeholder="Ej: Inicio de Clases, Suspensión de Actividades, etc."
                                   required>
                            @error('titulo')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Escribe un título claro y descriptivo para el anuncio.
                            </div>
                        </div>

                        <!-- Contenido -->
                        <div class="mb-3">
                            <label for="contenido" class="form-label">
                                <strong>Contenido del Anuncio</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('contenido') is-invalid @enderror" 
                                      id="contenido" 
                                      name="contenido" 
                                      rows="6" 
                                      placeholder="Describe detalladamente la información del anuncio..."
                                      required>{{ old('contenido') }}</textarea>
                            @error('contenido')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Proporciona toda la información relevante para los destinatarios del anuncio.
                            </div>
                        </div>

                        <!-- Fecha de Publicación -->
                        <div class="mb-3">
                            <label for="fecha_publicacion" class="form-label">
                                <strong>Fecha de Publicación</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local" 
                                   class="form-control @error('fecha_publicacion') is-invalid @enderror" 
                                   id="fecha_publicacion" 
                                   name="fecha_publicacion" 
                                   value="{{ old('fecha_publicacion', now()->format('Y-m-d\TH:i')) }}"
                                   required>
                            @error('fecha_publicacion')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Selecciona la fecha y hora en que quieres que se publique el anuncio.
                            </div>
                        </div>

                        <!-- Estado -->
                        <div class="mb-4">
                            <label class="form-label">
                                <strong>Estado del Anuncio</strong>
                            </label>
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="activo" 
                                       name="activo" 
                                       value="1" 
                                       {{ old('activo', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activo">
                                    <strong>Activar anuncio inmediatamente</strong>
                                </label>
                            </div>
                            <div class="form-text">
                                Si activas esta opción, el anuncio estará visible según la fecha de publicación.
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('anuncios.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Crear Anuncio
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Información Adicional -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información Importante
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Los anuncios activos se mostrarán en la vista pública según su fecha de publicación.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Puedes programar anuncios para fechas futuras.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Los anuncios inactivos no serán visibles para el público.
                        </li>
                        <li>
                            <i class="fas fa-check text-success me-2"></i>
                            Siempre podrás editar o eliminar los anuncios después de crearlos.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos adicionales -->
<style>
.breadcrumb {
    background-color: transparent;
    padding: 0;
    margin-bottom: 1rem;
}
.card {
    border: 1px solid #e3e6f0;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}
.form-label {
    font-weight: 600;
}
</style>
@endsection