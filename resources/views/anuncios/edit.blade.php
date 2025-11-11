@extends('layouts.app')

@section('title', 'Editar Anuncio: ' . $anuncio->titulo)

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
                            <li class="breadcrumb-item"><a href="{{ route('anuncios.show', $anuncio) }}">Detalle</a></li>
                            <li class="breadcrumb-item active">Editar</li>
                        </ol>
                    </nav>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="h3 mb-0">
                            <i class="fas fa-edit text-warning me-2"></i>Editar Anuncio
                        </h1>
                        <div class="btn-group">
                            <a href="{{ route('anuncios.show', $anuncio) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                            <a href="{{ route('anuncios.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-list me-1"></i> Ver Todos
                            </a>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">Editando: "{{ $anuncio->titulo }}"</p>
                </div>
            </div>

            <!-- Alertas -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Por favor corrige los siguientes errores:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <!-- Formulario de Edición -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-pencil-alt me-2"></i>Editar Información del Anuncio
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('anuncios.update', $anuncio) }}" method="POST">
                        @csrf
                        @method('PUT')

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
                                   value="{{ old('titulo', $anuncio->titulo) }}" 
                                   placeholder="Ej: Inicio de Clases, Suspensión de Actividades, etc."
                                   required>
                            @error('titulo')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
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
                                      rows="8" 
                                      placeholder="Describe detalladamente la información del anuncio..."
                                      required>{{ old('contenido', $anuncio->contenido) }}</textarea>
                            @error('contenido')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Puedes usar saltos de línea para organizar mejor la información.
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
                                   value="{{ old('fecha_publicacion', $anuncio->fecha_publicacion->format('Y-m-d\TH:i')) }}"
                                   required>
                            @error('fecha_publicacion')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                La fecha actual es: {{ now()->format('d/m/Y H:i') }}
                            </div>
                        </div>

                        <!-- Estado -->
                        <div class="mb-4">
                            <label class="form-label">
                                <strong>Estado del Anuncio</strong>
                            </label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="activo" 
                                       name="activo" 
                                       value="1" 
                                       {{ old('activo', $anuncio->activo) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activo">
                                    <strong>Anuncio Activo</strong>
                                </label>
                            </div>
                            <div class="form-text">
                                Los anuncios inactivos no serán visibles para el público.
                            </div>
                        </div>

                        <!-- Información Actual -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-info-circle me-2"></i>Información Actual
                                </h6>
                                <div class="row small">
                                    <div class="col-md-6">
                                        <strong>Creado por:</strong><br>
                                        {{ $anuncio->creador->nombre_completo ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Fecha de creación:</strong><br>
                                        {{ $anuncio->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('anuncios.show', $anuncio) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i> Cancelar
                                </a>
                            </div>
                            <div class="btn-group">
                                <button type="reset" class="btn btn-outline-warning">
                                    <i class="fas fa-undo me-1"></i> Restablecer
                                </button>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-1"></i> Actualizar Anuncio
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Acciones Adicionales -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white">
                            <h6 class="mb-0">
                                <i class="fas fa-trash me-2"></i>Eliminar Anuncio
                            </h6>
                        </div>
                        <div class="card-body">
                            <p class="card-text small">
                                Esta acción no se puede deshacer. El anuncio será eliminado permanentemente del sistema.
                            </p>
                            <form action="{{ route('anuncios.destroy', $anuncio) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('¿Estás seguro de eliminar permanentemente este anuncio?')">
                                    <i class="fas fa-trash me-1"></i> Eliminar Permanentemente
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">
                                <i class="fas fa-eye me-2"></i>Vista Previa
                            </h6>
                        </div>
                        <div class="card-body">
                            <p class="card-text small">
                                Ve cómo se verá el anuncio una vez publicado.
                            </p>
                            <a href="{{ route('anuncios.show', $anuncio) }}" class="btn btn-outline-primary btn-sm" target="_blank">
                                <i class="fas fa-external-link-alt me-1"></i> Ver Detalles
                            </a>
                        </div>
                    </div>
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
.form-check-input:checked {
    background-color: #ffc107;
    border-color: #ffc107;
}
.bg-light {
    background-color: #f8f9fc !important;
}
</style>

<!-- Script para el form-switch -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Restablecer formulario con confirmación
    document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
        if (!confirm('¿Restablecer todos los campos a sus valores originales?')) {
            e.preventDefault();
        }
    });
});
</script>
@endsection