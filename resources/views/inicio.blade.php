@extends('layouts.app')

@section('title', 'Inicio - Sistema Escolar')

@section('content')
<div class="row align-items-center mb-5 py-4">
    <div class="col-md-6">
        <h1 class="display-4 fw-bold text-primary">Bienvenido al Sistema Escolar</h1>
        <p class="lead">Sistema integral de gestión académica para instituciones educativas.</p>
        <div class="d-grid gap-2 d-md-flex">
            {{-- Botón SOLO para usuarios NO alumnos --}}
            @if(auth()->user()->rol !== 'alumno')
            <a href="{{ route('solicitudes.create') }}" class="btn btn-primary btn-lg me-2">Solicitar Ingreso</a>
            @endif
            <a href="{{ route('anuncios.publicos') }}" class="btn btn-outline-primary btn-lg">Ver Anuncios</a>
        </div>
    </div>
    <div class="col-md-6 text-center">
        <div class="bg-primary text-white rounded-circle p-5 d-inline-block">
            <h1 class="display-1">🏫</h1>
        </div>
    </div>
</div>

<!-- Tarjetas de Estadísticas -->
<div class="row mb-5">
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center border-primary">
            <div class="card-body">
                <h3 class="text-primary">{{ \App\Models\Usuario::count() }}</h3>
                <p class="mb-0 text-muted">Usuarios Registrados</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center border-success">
            <div class="card-body">
                <h3 class="text-success">{{ \App\Models\Grupo::count() }}</h3>
                <p class="mb-0 text-muted">Grupos Activos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center border-warning">
            <div class="card-body">
                <h3 class="text-warning">{{ \App\Models\Anuncio::where('activo', true)->count() }}</h3>
                <p class="mb-0 text-muted">Anuncios Activos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center border-info">
            <div class="card-body">
                <h3 class="text-info">{{ \App\Models\Solicitud::where('estatus', 'pendiente')->count() }}</h3>
                <p class="mb-0 text-muted">Solicitudes Pendientes</p>
            </div>
        </div>
    </div>
</div>

<!-- Misión, Visión y Contacto -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="mb-4 border-bottom pb-2">🏆 Nuestra Institución</h2>
        
        <div class="accordion" id="institucionAccordion">
            <!-- Misión -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="misionHeading">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#misionCollapse" aria-expanded="true" aria-controls="misionCollapse">
                        📋 Misión
                    </button>
                </h2>
                <div id="misionCollapse" class="accordion-collapse collapse show" 
                     aria-labelledby="misionHeading" data-bs-parent="#institucionAccordion">
                    <div class="accordion-body">
                        <p class="lead">Formar individuos competentes, críticos y comprometidos con su entorno social, 
                        a través de una educación integral de calidad que fomente valores, conocimientos y habilidades 
                        para la vida.</p>
                    </div>
                </div>
            </div>
            
            <!-- Visión -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="visionHeading">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#visionCollapse" aria-expanded="false" aria-controls="visionCollapse">
                        🎯 Visión
                    </button>
                </h2>
                <div id="visionCollapse" class="accordion-collapse collapse" 
                     aria-labelledby="visionHeading" data-bs-parent="#institucionAccordion">
                    <div class="accordion-body">
                        <p class="lead">Ser reconocidos como una institución educativa líder en la formación de personas 
                        íntegras, innovadoras y socialmente responsables, que contribuyan al desarrollo sostenible 
                        de nuestra sociedad.</p>
                    </div>
                </div>
            </div>
            
            <!-- Contacto -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="contactoHeading">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#contactoCollapse" aria-expanded="false" aria-controls="contactoCollapse">
                        📞 Contacto
                    </button>
                </h2>
                <div id="contactoCollapse" class="accordion-collapse collapse" 
                     aria-labelledby="contactoHeading" data-bs-parent="#institucionAccordion">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Información de Contacto</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2">📍 <strong>Dirección:</strong> Calle Principal #123, Ciudad</li>
                                    <li class="mb-2">📞 <strong>Teléfono:</strong> (123) 456-7890</li>
                                    <li class="mb-2">📧 <strong>Email:</strong> info@colegio.edu</li>
                                    <li class="mb-2">🕒 <strong>Horario:</strong> Lunes a Viernes 7:00 AM - 4:00 PM</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>Redes Sociales</h5>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-outline-primary btn-sm">Facebook</a>
                                    <a href="#" class="btn btn-outline-info btn-sm">Twitter</a>
                                    <a href="#" class="btn btn-outline-danger btn-sm">Instagram</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Resto del contenido existente (Últimos Anuncios y Acciones Rápidas) -->
@php
    $anuncios = \App\Models\Anuncio::where('activo', true)
        ->where('fecha_publicacion', '<=', now())
        ->orderBy('fecha_publicacion', 'desc')
        ->take(3)
        ->get();
@endphp

@if($anuncios->count() > 0)
<div class="row">
    <div class="col-12">
        <h2 class="mb-4 border-bottom pb-2">📢 Últimos Anuncios</h2>
        
        @foreach($anuncios as $anuncio)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title text-primary">{{ $anuncio->titulo }}</h5>
                <p class="card-text">{{ Str::limit($anuncio->contenido, 200) }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        📅 Publicado: {{ $anuncio->fecha_publicacion->format('d/m/Y') }}
                    </small>
                    <a href="{{ route('anuncios.show', $anuncio) }}" class="btn btn-sm btn-outline-primary">
                        Leer más
                    </a>
                </div>
            </div>
        </div>
        @endforeach
        
        <div class="text-center mt-4">
            <a href="{{ route('anuncios.publicos') }}" class="btn btn-primary">
                Ver Todos los Anuncios
            </a>
        </div>
    </div>
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <h5 class="text-muted">No hay anuncios publicados aún</h5>
                <p class="text-muted">Los anuncios aparecerán aquí cuando sean publicados.</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Acciones Rápidas -->
<div class="row mt-5">
    <div class="col-12">
        <h3 class="mb-4">🚀 Acciones Rápidas</h3>
        <div class="row">
            @if(auth()->user()->rol === 'alumno')
                {{-- SOLO para ALUMNOS: Una sola tarjeta de Horarios modificada --}}
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5>⏰ Horarios</h5>
                            <p>Mis horarios de clase</p>
                            <a href="{{ route('horarios.index') }}" class="btn btn-outline-warning">Ver</a>
                        </div>
                    </div>
                </div>
            @else
                {{-- Para ADMIN y PROFESOR: Las 3 tarjetas originales --}}
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5>👥 Usuarios</h5>
                            <p>Gestiona usuarios del sistema</p>
                            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-primary">Administrar</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5>📚 Grupos</h5>
                            <p>Administra grupos escolares</p>
                            <a href="{{ route('grupos.index') }}" class="btn btn-outline-success">Gestionar</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5>⏰ Horarios</h5>
                            <p>Configura horarios de clases</p>
                            <a href="{{ route('horarios.index') }}" class="btn btn-outline-warning">Organizar</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection