@extends('layouts.app')

@section('title', 'Dashboard - Administrador')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-primary">👨‍💼 Panel de Administración</h1>
            <div class="badge bg-primary fs-6">Administrador</div>
        </div>
    </div>
</div>

<!-- Estadísticas Rápidas -->
<div class="row mb-5">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Usuarios
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\Usuario::count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-primary">👥</i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Grupos Activos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\Grupo::count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chalkboard fa-2x text-success">📚</i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Solicitudes Pendientes
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\Solicitud::where('estatus', 'pendiente')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-warning">📋</i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Anuncios Activos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\Anuncio::where('activo', true)->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bullhorn fa-2x text-info">📢</i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Acciones Rápidas -->
<div class="row mb-5">
    <div class="col-12">
        <h3 class="mb-4">🚀 Acciones Rápidas</h3>
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="text-primary mb-3" style="font-size: 2rem;">👥</div>
                        <h5>Gestionar Usuarios</h5>
                        <p class="text-muted small">Administrar todos los usuarios del sistema</p>
                        <a href="{{ route('usuarios.index') }}" class="btn btn-primary btn-sm">Acceder</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="text-success mb-3" style="font-size: 2rem;">📚</div>
                        <h5>Gestionar Grupos</h5>
                        <p class="text-muted small">Administrar grupos escolares</p>
                        <a href="{{ route('grupos.index') }}" class="btn btn-success btn-sm">Acceder</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="text-warning mb-3" style="font-size: 2rem;">📋</div>
                        <h5>Revisar Solicitudes</h5>
                        <p class="text-muted small">Aprobar o rechazar solicitudes de ingreso</p>
                        <a href="{{ route('solicitudes.index') }}" class="btn btn-warning btn-sm">Revisar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <div class="text-info mb-3" style="font-size: 2rem;">📢</div>
                        <h5>Publicar Anuncios</h5>
                        <p class="text-muted small">Crear anuncios institucionales</p>
                        <a href="{{ route('anuncios.create') }}" class="btn btn-info btn-sm">Publicar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Solicitudes Pendientes (si hay) -->
@php
    $solicitudesPendientes = \App\Models\Solicitud::where('estatus', 'pendiente')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
@endphp

@if($solicitudesPendientes->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">⚠️ Solicitudes Pendientes de Revisión</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Semestre</th>
                                <th>Especialidad</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($solicitudesPendientes as $solicitud)
                            <tr>
                                <td>{{ $solicitud->nombre_completo }}</td>
                                <td>{{ $solicitud->email }}</td>
                                <td>{{ $solicitud->semestre }}</td>
                                <td>{{ $solicitud->especialidad }}</td>
                                <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('solicitudes.show', $solicitud) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('solicitudes.index') }}" class="btn btn-warning">Ver Todas las Solicitudes</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection