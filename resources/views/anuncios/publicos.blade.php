@extends('layouts.app')

@section('title', 'Anuncios - ' . config('app.name'))

@section('content')
<div class="container py-4">
    <!-- Header Público -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-5 text-primary mb-3">
                <i class="fas fa-bullhorn me-3"></i>Anuncios Institucionales
            </h1>
            <p class="lead text-muted">
                Mantente informado sobre las últimas noticias y avisos importantes
            </p>
            
            <!-- Botones de Navegación para Usuarios Autenticados -->
            @auth
            <div class="mt-4">
                @if(Auth::user()->esAdministrador() || Auth::user()->esProfesor())
                <a href="{{ route('anuncios.create') }}" class="btn btn-primary me-2">
                    <i class="fas fa-plus me-1"></i> Crear Anuncio
                </a>
                @endif
                <a href="{{ route('anuncios.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-cog me-1"></i> Panel de Administración
                </a>
            </div>
            @else
            <div class="mt-3">
                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                    <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión
                </a>
            </div>
            @endauth
        </div>
    </div>

    <!-- Filtros Rápidos -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="mb-0 text-muted">
                                <i class="fas fa-filter me-2"></i>
                                Mostrando <strong>{{ $anuncios->count() }}</strong> anuncios activos
                            </h6>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary active" data-filter="all">
                                    Todos
                                </button>
                                <button type="button" class="btn btn-outline-primary" data-filter="recientes">
                                    Más Recientes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Anuncios Públicos -->
    @if($anuncios->count() > 0)
        <div class="row" id="anuncios-container">
            @foreach($anuncios as $anuncio)
            <div class="col-lg-6 mb-4 anuncio-item" data-date="{{ $anuncio->fecha_publicacion->format('Y-m-d') }}">
                <div class="card h-100 border-0 shadow-sm anuncio-card 
                    {{ $anuncio->fecha_publicacion->gt(now()->subDays(3)) ? 'border-start border-4 border-success' : '' }}">
                    <div class="card-body">
                        <!-- Header del Anuncio -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-primary mb-2">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $anuncio->fecha_publicacion->format('d/m/Y') }}
                                </span>
                                @if($anuncio->fecha_publicacion->gt(now()->subDays(1)))
                                <span class="badge bg-success ms-1">
                                    <i class="fas fa-star me-1"></i>Nuevo
                                </span>
                                @endif
                            </div>
                            <div class="text-muted">
                                <small>
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $anuncio->fecha_publicacion->format('h:i A') }}
                                </small>
                            </div>
                        </div>

                        <!-- Título -->
                        <h5 class="card-title text-primary mb-3">
                            {{ $anuncio->titulo }}
                        </h5>

                        <!-- Contenido -->
                        <div class="card-text mb-4">
                            <div class="anuncio-contenido">
                                {!! nl2br(e(Str::limit($anuncio->contenido, 200))) !!}
                            </div>
                            @if(strlen($anuncio->contenido) > 200)
                            <div class="mt-2">
                                <a href="{{ route('anuncios.show', $anuncio) }}" class="btn btn-sm btn-outline-primary">
                                    Leer más <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                            @endif
                        </div>

                        <!-- Footer -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="fas fa-user me-1"></i>
                                Por: {{ $anuncio->creador->nombre_completo ?? 'Administración' }}
                            </div>
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-eye me-1"></i>
                                    Publicado {{ $anuncio->fecha_publicacion->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Mensaje cuando no hay anuncios recientes -->
        @if($anuncios->where('fecha_publicacion', '>', now()->subDays(7))->isEmpty())
        <div class="row mt-5">
            <div class="col-12 text-center">
                <div class="card border-0 bg-light">
                    <div class="card-body py-5">
                        <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No hay anuncios recientes</h4>
                        <p class="text-muted">
                            Revisa los anuncios anteriores o vuelve pronto para nuevas actualizaciones.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif

    @else
        <!-- Estado Vacío -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-bullhorn fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">No hay anuncios disponibles</h3>
                        <p class="text-muted mb-4">
                            Actualmente no hay anuncios activos para mostrar.
                        </p>
                        @auth
                            @if(Auth::user()->esAdministrador() || Auth::user()->esProfesor())
                            <a href="{{ route('anuncios.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus me-2"></i> Crear Primer Anuncio
                            </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Información Adicional -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-light border-0">
                <div class="card-body text-center">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-info-circle me-2"></i>¿Necesitas más información?
                    </h5>
                    <p class="text-muted mb-0">
                        Si tienes preguntas sobre algún anuncio, contacta a la administración 
                        o visita la oficina correspondiente.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos Personalizados -->
<style>
.anuncio-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    border-radius: 12px;
}

.anuncio-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.anuncio-contenido {
    line-height: 1.6;
    color: #495057;
}

.border-success {
    border-left-color: #198754 !important;
}

.display-5 {
    font-size: 2.5rem;
    font-weight: 300;
}

.card {
    border-radius: 12px;
}
</style>

<!-- JavaScript para Filtros -->
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('[data-filter]');
    const anuncioItems = document.querySelectorAll('.anuncio-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remover clase active de todos los botones
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Agregar clase active al botón clickeado
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            anuncioItems.forEach(item => {
                if (filter === 'all') {
                    item.style.display = 'block';
                } else if (filter === 'recientes') {
                    const itemDate = new Date(item.getAttribute('data-date'));
                    const oneWeekAgo = new Date();
                    oneWeekAgo.setDate(oneWeekAgo.getDate() - 7);
                    
                    if (itemDate >= oneWeekAgo) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
        });
    });
});
</script>
@endsection
@endsection