@extends('layouts.app')

@section('title', 'Dashboard - Alumno')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-info">🎓 Panel del Alumno</h1>
            <div class="badge bg-info fs-6">Alumno</div>
        </div>
        <p class="text-muted">Bienvenido, {{ Auth::user()->nombre_completo }}</p>
    </div>
</div>

<!-- Información del Alumno -->
<div class="row mb-5">
    <div class="col-md-8">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">ℹ️ Mi Información</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nombre:</strong> {{ Auth::user()->nombre_completo }}</p>
                        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Rol:</strong> <span class="badge bg-info">Alumno</span></p>
                        <p><strong>Estatus:</strong> 
                            <span class="badge {{ Auth::user()->estatus == 'activo' ? 'bg-success' : 'bg-warning' }}">
                                {{ Auth::user()->estatus }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">🚀 Acciones</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('horarios.index') }}" class="btn btn-outline-primary">📅 Ver Horarios</a>
                    <a href="{{ route('anuncios.publicos') }}" class="btn btn-outline-success">📢 Ver Anuncios</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Anuncios Recientes -->
@php
    $anunciosRecientes = \App\Models\Anuncio::where('activo', true)
        ->where('fecha_publicacion', '<=', now())
        ->orderBy('fecha_publicacion', 'desc')
        ->take(3)
        ->get();
@endphp

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">📢 Anuncios Recientes</h5>
            </div>
            <div class="card-body">
                @if($anunciosRecientes->count() > 0)
                    @foreach($anunciosRecientes as $anuncio)
                    <div class="card mb-3">
                        <div class="card-body">
                            <h6 class="card-title text-primary">{{ $anuncio->titulo }}</h6>
                            <p class="card-text">{{ Str::limit($anuncio->contenido, 150) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    📅 {{ $anuncio->fecha_publicacion->format('d/m/Y') }}
                                </small>
                                <a href="{{ route('anuncios.publicos') }}" class="btn btn-sm btn-outline-primary">
                                    Leer más
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <div class="text-muted mb-2" style="font-size: 2rem;">📢</div>
                        <p class="text-muted">No hay anuncios recientes</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection