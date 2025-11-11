@extends('layouts.app')

@section('title', 'Gestión de Contenido del Sitio')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Gestión de Contenido</li>
                </ol>
            </nav>
            
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-file-alt text-primary me-2"></i>Gestión de Contenido del Sitio
                    </h1>
                    <p class="text-muted mb-0">Administra las páginas estáticas del sitio web</p>
                </div>
                <a href="{{ route('inicio') }}" class="btn btn-outline-primary">
                    <i class="fas fa-eye me-1"></i> Ver Sitio Público
                </a>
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

    <!-- Tarjetas de Contenido -->
    <div class="row">
        <!-- Misión -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bullseye me-2"></i>Misión
                    </h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="mb-3 flex-grow-1">
                        <p class="card-text text-muted">
                            @if($contenidos->where('seccion', 'mision')->first())
                                {{ Str::limit($contenidos->where('seccion', 'mision')->first()->contenido, 120) }}
                            @else
                                <span class="text-danger">Contenido no definido</span>
                            @endif
                        </p>
                    </div>
                    <div class="mt-auto">
                        <div class="d-grid gap-2">
                            <a href="{{ route('contenido.edit', $contenidos->where('seccion', 'mision')->first()) }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-edit me-1"></i> Editar Contenido
                            </a>
                            <a href="{{ route('mision') }}" 
                               class="btn btn-outline-secondary btn-sm" 
                               target="_blank">
                                <i class="fas fa-external-link-alt me-1"></i> Ver Página Pública
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="fas fa-history me-1"></i>
                        @if($contenidos->where('seccion', 'mision')->first() && $contenidos->where('seccion', 'mision')->first()->actualizador)
                            Actualizado por: {{ $contenidos->where('seccion', 'mision')->first()->actualizador->nombre_completo }}
                        @else
                            Sin actualizaciones recientes
                        @endif
                    </small>
                </div>
            </div>
        </div>

        <!-- Visión -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-eye me-2"></i>Visión
                    </h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="mb-3 flex-grow-1">
                        <p class="card-text text-muted">
                            @if($contenidos->where('seccion', 'vision')->first())
                                {{ Str::limit($contenidos->where('seccion', 'vision')->first()->contenido, 120) }}
                            @else
                                <span class="text-danger">Contenido no definido</span>
                            @endif
                        </p>
                    </div>
                    <div class="mt-auto">
                        <div class="d-grid gap-2">
                            <a href="{{ route('contenido.edit', $contenidos->where('seccion', 'vision')->first()) }}" 
                               class="btn btn-outline-success btn-sm">
                                <i class="fas fa-edit me-1"></i> Editar Contenido
                            </a>
                            <a href="{{ route('vision') }}" 
                               class="btn btn-outline-secondary btn-sm" 
                               target="_blank">
                                <i class="fas fa-external-link-alt me-1"></i> Ver Página Pública
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="fas fa-history me-1"></i>
                        @if($contenidos->where('seccion', 'vision')->first() && $contenidos->where('seccion', 'vision')->first()->actualizador)
                            Actualizado por: {{ $contenidos->where('seccion', 'vision')->first()->actualizador->nombre_completo }}
                        @else
                            Sin actualizaciones recientes
                        @endif
                    </small>
                </div>
            </div>
        </div>

        <!-- Contacto -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-address-book me-2"></i>Contacto
                    </h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="mb-3 flex-grow-1">
                        <p class="card-text text-muted">
                            @if($contenidos->where('seccion', 'contacto')->first())
                                {{ Str::limit($contenidos->where('seccion', 'contacto')->first()->contenido, 120) }}
                            @else
                                <span class="text-danger">Contenido no definido</span>
                            @endif
                        </p>
                    </div>
                    <div class="mt-auto">
                        <div class="d-grid gap-2">
                            <a href="{{ route('contenido.edit', $contenidos->where('seccion', 'contacto')->first()) }}" 
                               class="btn btn-outline-info btn-sm">
                                <i class="fas fa-edit me-1"></i> Editar Contenido
                            </a>
                            <a href="{{ route('contacto') }}" 
                               class="btn btn-outline-secondary btn-sm" 
                               target="_blank">
                                <i class="fas fa-external-link-alt me-1"></i> Ver Página Pública
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="fas fa-history me-1"></i>
                        @if($contenidos->where('seccion', 'contacto')->first() && $contenidos->where('seccion', 'contacto')->first()->actualizador)
                            Actualizado por: {{ $contenidos->where('seccion', 'contacto')->first()->actualizador->nombre_completo }}
                        @else
                            Sin actualizaciones recientes
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Información del Sistema -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información del Sistema
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="border-end">
                                <h4 class="text-primary mb-1">{{ $contenidos->count() }}/3</h4>
                                <small class="text-muted">Secciones Configuradas</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-end">
                                <h4 class="text-success mb-1">
                                    {{ $contenidos->where('actualizado_por', '!=', null)->count() }}
                                </h4>
                                <small class="text-muted">Secciones Actualizadas</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-end">
                                <h4 class="text-info mb-1">
                                    {{ $contenidos->where('updated_at', '>=', now()->subDays(30))->count() }}
                                </h4>
                                <small class="text-muted">Actualizadas este mes</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div>
                                <h4 class="text-warning mb-1">
                                    {{ $contenidos->where('actualizado_por', null)->count() }}
                                </h4>
                                <small class="text-muted">Por Configurar</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Instrucciones -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-lightbulb me-2"></i>Instrucciones de Uso
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Haz clic en "Editar Contenido" para modificar cada sección
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Usa "Ver Página Pública" para previsualizar los cambios
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Los cambios se reflejan inmediatamente en el sitio público
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Solo administradores pueden editar este contenido
                                </li>
                            </ul>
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
    border-radius: 10px;
    transition: transform 0.2s ease-in-out;
}
.card:hover {
    transform: translateY(-2px);
}
.border-end {
    border-right: 1px solid #dee2e6 !important;
}
</style>
@endsection