@extends('layouts.app')

@section('title', $anuncio->titulo)

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('anuncios.index') }}">Anuncios</a></li>
                    <li class="breadcrumb-item active">Detalle</li>
                </ol>
            </nav>
            
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-bullhorn text-primary me-2"></i>Detalle del Anuncio
                    </h1>
                    <p class="text-muted mb-0">Información completa del anuncio</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('anuncios.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                    @if(Auth::user()->esAdministrador() || Auth::user()->esProfesor())
                    <a href="{{ route('anuncios.edit', $anuncio) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Editar
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row">
        <!-- Información Principal -->
        <div class="col-lg-8">
            <!-- Tarjeta del Anuncio -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-newspaper me-2"></i>{{ $anuncio->titulo }}
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Contenido -->
                    <div class="mb-4">
                        <h5 class="text-muted mb-3">Contenido:</h5>
                        <div class="bg-light p-4 rounded">
                            {!! nl2br(e($anuncio->contenido)) !!}
                        </div>
                    </div>

                    <!-- Información de Publicación -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary rounded-circle p-2 me-3">
                                    <i class="fas fa-calendar-alt text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Fecha de Publicación</small>
                                    <strong>{{ $anuncio->fecha_publicacion->format('d/m/Y \\a \\l\\a\\s h:i A') }}</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-info rounded-circle p-2 me-3">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Publicado hace</small>
                                    <strong>{{ $anuncio->fecha_publicacion->diffForHumans() }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Información -->
        <div class="col-lg-4">
            <!-- Estado del Anuncio -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Estado del Anuncio
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($anuncio->activo)
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <div class="badge bg-success fs-6 p-2">
                                <i class="fas fa-check me-1"></i> ANUNCIO ACTIVO
                            </div>
                        @else
                            <i class="fas fa-pause-circle fa-3x text-secondary mb-3"></i>
                            <div class="badge bg-secondary fs-6 p-2">
                                <i class="fas fa-pause me-1"></i> ANUNCIO INACTIVO
                            </div>
                        @endif
                    </div>

                    @if($anuncio->fecha_publicacion > now())
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-clock me-2"></i>
                        <strong>Anuncio Programado</strong>
                        <br>
                        <small>Se publicará el {{ $anuncio->fecha_publicacion->format('d/m/Y \\a \\l\\a\\s h:i A') }}</small>
                    </div>
                    @else
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-check me-2"></i>
                        <strong>Anuncio Publicado</strong>
                        <br>
                        <small>Visible para los usuarios</small>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Información del Creador -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>Creado Por
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ $anuncio->creador->nombre_completo ?? 'N/A' }}</h6>
                            <p class="text-muted mb-1 small">
                                {{ $anuncio->creador->rol ?? 'Usuario del sistema' }}
                            </p>
                            <small class="text-muted">
                                <i class="fas fa-envelope me-1"></i>
                                {{ $anuncio->creador->email ?? 'N/A' }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones Rápidas -->
            @if(Auth::user()->esAdministrador() || Auth::user()->esProfesor())
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-cog me-2"></i>Acciones
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <!-- Activar/Desactivar -->
                        @if($anuncio->activo)
                        <form action="{{ route('anuncios.desactivar', $anuncio) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-warning w-100"
                                    onclick="return confirm('¿Desactivar este anuncio?')">
                                <i class="fas fa-pause me-2"></i> Desactivar Anuncio
                            </button>
                        </form>
                        @else
                        <form action="{{ route('anuncios.activar', $anuncio) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-success w-100"
                                    onclick="return confirm('¿Activar este anuncio?')">
                                <i class="fas fa-play me-2"></i> Activar Anuncio
                            </button>
                        </form>
                        @endif

                        <!-- Eliminar -->
                        <form action="{{ route('anuncios.destroy', $anuncio) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger w-100"
                                    onclick="return confirm('¿Eliminar permanentemente este anuncio?')">
                                <i class="fas fa-trash me-2"></i> Eliminar Anuncio
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Información del Sistema -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-database me-2"></i>Información del Sistema
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <small class="text-muted d-block">ID del Anuncio</small>
                            <strong>#{{ $anuncio->id }}</strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Fecha de Creación</small>
                            <strong>{{ $anuncio->created_at->format('d/m/Y h:i A') }}</strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Última Actualización</small>
                            <strong>{{ $anuncio->updated_at->format('d/m/Y h:i A') }}</strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Creado hace</small>
                            <strong>{{ $anuncio->created_at->diffForHumans() }}</strong>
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
.bg-light {
    background-color: #f8f9fc !important;
}
</style>
@endsection