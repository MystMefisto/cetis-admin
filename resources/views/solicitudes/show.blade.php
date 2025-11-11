@extends('layouts.app')

@section('title', 'Detalle de Solicitud - ' . $solicitud->nombre_completo)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('solicitudes.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Volver a la lista
                </a>
                <h1 class="h3 text-primary">📋 Detalle de Solicitud</h1>
            </div>
            <div class="btn-group">
                @if($solicitud->estatus == 'pendiente' && Auth::user()->esAdministrador())
                <form action="{{ route('solicitudes.aprobar', $solicitud->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success"
                        onclick="return confirm('¿Estás seguro de APROBAR la solicitud de {{ $solicitud->nombre_completo }}?')">
                        ✅ Aprobar
                    </button>
                </form>
                <form action="{{ route('solicitudes.rechazar', $solicitud->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger"
                        onclick="return confirm('¿Estás seguro de RECHAZAR la solicitud de {{ $solicitud->nombre_completo }}?')">
                        ❌ Rechazar
                    </button>
                </form>
                @endif
                <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary">
                    📋 Lista
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Información Principal -->
    <div class="col-md-8">
        <!-- Información Personal -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">👤 Información Personal</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Nombre Completo:</strong>
                        <h4 class="text-primary">{{ $solicitud->nombre_completo }}</h4>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Email:</strong>
                        <p class="fs-5">{{ $solicitud->email }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Teléfono:</strong>
                        <p class="fs-5">{{ $solicitud->telefono }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Estatus:</strong>
                        <p>
                            @if($solicitud->estatus == 'pendiente')
                            <span class="badge bg-warning fs-6">⏳ Pendiente de Revisión</span>
                            @elseif($solicitud->estatus == 'aprobada')
                            <span class="badge bg-success fs-6">✅ Aprobada</span>
                            @else
                            <span class="badge bg-danger fs-6">❌ Rechazada</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información Académica -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">🎓 Información Académica Solicitada</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <strong>Semestre:</strong>
                        <p>
                            <span class="badge bg-info fs-6">{{ $solicitud->semestre }}° Semestre</span>
                        </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Especialidad:</strong>
                        <p>
                            <span class="badge bg-primary fs-6">{{ $solicitud->especialidad }}</span>
                        </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Turno:</strong>
                        <p>
                            @if($solicitud->turno == 'matutino')
                            <span class="badge bg-warning fs-6">🌅 Matutino</span>
                            @else
                            <span class="badge bg-warning fs-6">🌇 Vespertino</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información de Validación -->
        @if($solicitud->estatus != 'pendiente')
        <div class="card border-{{ $solicitud->estatus == 'aprobada' ? 'success' : 'danger' }}">
            <div class="card-header bg-{{ $solicitud->estatus == 'aprobada' ? 'success' : 'danger' }} text-white">
                <h5 class="mb-0">
                    @if($solicitud->estatus == 'aprobada')
                    ✅ Información de Aprobación
                    @else
                    ❌ Información de Rechazo
                    @endif
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Validado por:</strong>
                        <p>
                            @if($solicitud->validador)
                            {{ $solicitud->validador->nombre_completo }}
                            @else
                            <span class="text-muted">No especificado</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Fecha de Validación:</strong>
                        <p>
                            @if($solicitud->updated_at)
                            {{ $solicitud->updated_at->format('d/m/Y H:i') }}
                            @else
                            <span class="text-muted">No especificada</span>
                            @endif
                        </p>
                    </div>
                </div>
                @if($solicitud->estatus == 'aprobada')
                <div class="alert alert-success">
                    <strong>🎉 ¡Solicitud Aprobada!</strong><br>
                    Esta solicitud ha sido aprobada. El siguiente paso es crear el usuario correspondiente en el sistema.
                </div>
                @else
                <div class="alert alert-danger">
                    <strong>⚠️ Solicitud Rechazada</strong><br>
                    Esta solicitud ha sido rechazada. El solicitante puede contactar a la administración para más información.
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Resumen -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="solicitud-avatar bg-primary text-white mx-auto mb-3">
                    {{ strtoupper(substr($solicitud->nombre_completo, 0, 1)) }}
                </div>
                <h5 class="card-title">{{ $solicitud->nombre_completo }}</h5>
                <p class="text-muted">{{ $solicitud->email }}</p>

                <div class="estatus-badge mb-3">
                    @if($solicitud->estatus == 'pendiente')
                    <span class="badge bg-warning fs-6 p-2">⏳ Pendiente</span>
                    @elseif($solicitud->estatus == 'aprobada')
                    <span class="badge bg-success fs-6 p-2">✅ Aprobada</span>
                    @else
                    <span class="badge bg-danger fs-6 p-2">❌ Rechazada</span>
                    @endif
                </div>

                <div class="d-grid gap-2">
                    <a href="mailto:{{ $solicitud->email }}" class="btn btn-outline-primary">
                        📧 Contactar
                    </a>
                </div>
            </div>
        </div>

        <!-- Información de la Solicitud -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">📊 Detalles de la Solicitud</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <h5 class="text-primary mb-0">{{ $solicitud->semestre }}°</h5>
                        <small class="text-muted">Semestre</small>
                    </div>
                    <div class="col-6 mb-3">
                        <h5 class="text-success mb-0">
                            @if($solicitud->turno == 'matutino') 🌅 @else 🌇 @endif
                        </h5>
                        <small class="text-muted">Turno</small>
                    </div>
                    <div class="col-12">
                        <h5 class="text-warning mb-0">{{ $solicitud->especialidad }}</h5>
                        <small class="text-muted">Especialidad</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Acciones Rápidas (Solo para administradores) -->
@if(Auth::user()->esAdministrador())
<div class="card">
    <div class="card-header bg-warning text-dark">
        <h6 class="mb-0">⚡ Acciones Rápidas</h6>
    </div>
    <div class="card-body">
        <div class="d-grid gap-2">
            @if($solicitud->estatus == 'pendiente')
            <form action="/solicitudes/{{ $solicitud->id }}/aprobar" method="POST" class="d-grid">
                @csrf
                <button type="submit" class="btn btn-success btn-sm"
                    onclick="return confirm('¿Estás seguro de APROBAR esta solicitud?')">
                    ✅ Aprobar Solicitud
                </button>
            </form>
            <form action="/solicitudes/{{ $solicitud->id }}/rechazar" method="POST" class="d-grid">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('¿Estás seguro de RECHAZAR esta solicitud?')">
                    ❌ Rechazar Solicitud
                </button>
            </form>
            @endif

            @if($solicitud->estatus == 'aprobada')
            <a href="{{ route('usuarios.create') }}?solicitud_id={{ $solicitud->id }}"
                class="btn btn-info btn-sm">
                👥 Crear Usuario
            </a>
            @endif

            <form action="/solicitudes/{{ $solicitud->id }}" method="POST" class="d-grid">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm"
                    onclick="return confirm('¿Estás seguro de ELIMINAR esta solicitud?')">
                    🗑️ Eliminar Solicitud
                </button>
            </form>
        </div>
    </div>
</div>
@endif

        <!-- Información del Sistema -->
<div class="card mt-4">
    <div class="card-header bg-light">
        <h6 class="mb-0">ℹ️ Información del Sistema</h6>
    </div>
    <div class="card-body">
        <small class="text-muted">
            <strong>ID:</strong> {{ $solicitud->id }}<br>
            <strong>Enviada:</strong> 
                @if($solicitud->created_at)
                    {{ $solicitud->created_at->format('d/m/Y H:i') }}
                @else
                    <span class="text-muted">No especificada</span>
                @endif
            <br>
            <strong>Hace:</strong> 
                @if($solicitud->created_at)
                    {{ $solicitud->created_at->diffForHumans() }}
                @else
                    <span class="text-muted">No especificado</span>
                @endif
            <br>
            @if($solicitud->estatus != 'pendiente' && $solicitud->updated_at)
            <strong>Procesada:</strong> {{ $solicitud->updated_at->diffForHumans() }}
            @endif
        </small>
    </div>
</div>
    </div>
</div>

<style>
.solicitud-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 24px;
    border: 3px solid #dee2e6;
}
.estatus-badge .badge {
    font-size: 14px;
    line-height: 1.4;
}
</style>
@endsection