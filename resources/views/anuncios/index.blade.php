@extends('layouts.app')

@section('title', 'Anuncios')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">
                    <i class="fas fa-bullhorn text-primary me-2"></i>Anuncios
                </h1>
                @if(Auth::user()->esAdministrador() || Auth::user()->esProfesor())
                <a href="{{ route('anuncios.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Nuevo Anuncio
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Mensajes -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Lista de Anuncios -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Lista de Anuncios</h5>
                </div>
                <div class="card-body">
                    @if($anuncios->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Título</th>
                                        <th>Estado</th>
                                        <th>Fecha Publicación</th>
                                        <th>Creado por</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($anuncios as $anuncio)
                                    <tr>
                                        <td>
                                            <strong>{{ $anuncio->titulo }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ Str::limit($anuncio->contenido, 80) }}
                                            </small>
                                        </td>
                                        <td>
                                            @if($anuncio->activo)
                                                <span class="badge bg-success">Activo</span>
                                            @else
                                                <span class="badge bg-secondary">Inactivo</span>
                                            @endif
                                            
                                            @if($anuncio->fecha_publicacion > now())
                                                <br>
                                                <small class="text-warning">
                                                    <i class="fas fa-clock me-1"></i>Programado
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $anuncio->fecha_publicacion->format('d/m/Y') }}
                                            <br>
                                            <small class="text-muted">
                                                {{ $anuncio->fecha_publicacion->format('h:i A') }}
                                            </small>
                                        </td>
                                        <td>
                                            {{ $anuncio->creador->nombre_completo ?? 'N/A' }}
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <!-- Ver -->
                                                <a href="{{ route('anuncios.show', $anuncio) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <!-- Editar -->
                                                @if(Auth::user()->esAdministrador() || Auth::user()->esProfesor())
                                                <a href="{{ route('anuncios.edit', $anuncio) }}" 
                                                   class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @endif
                                                
                                                <!-- Activar/Desactivar -->
                                                @if(Auth::user()->esAdministrador() || Auth::user()->esProfesor())
                                                    @if($anuncio->activo)
                                                        <form action="{{ route('anuncios.desactivar', $anuncio) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-warning"
                                                                    onclick="return confirm('¿Desactivar este anuncio?')">
                                                                <i class="fas fa-pause"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('anuncios.activar', $anuncio) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-success"
                                                                    onclick="return confirm('¿Activar este anuncio?')">
                                                                <i class="fas fa-play"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                                
                                                <!-- Eliminar -->
                                                @if(Auth::user()->esAdministrador() || Auth::user()->esProfesor())
                                                <form action="{{ route('anuncios.destroy', $anuncio) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('¿Eliminar este anuncio?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">No hay anuncios</h4>
                            <p class="text-muted">No se han creado anuncios en el sistema.</p>
                            @if(Auth::user()->esAdministrador() || Auth::user()->esProfesor())
                            <a href="{{ route('anuncios.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Crear Anuncio
                            </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection