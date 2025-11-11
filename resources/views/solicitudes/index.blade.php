@extends('layouts.app')

@section('title', 'Gestión de Solicitudes - Administrador')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-warning">📋 Gestión de Solicitudes</h1>
            <a href="{{ route('solicitudes.create') }}" class="btn btn-success">
                📝 Nueva Solicitud
            </a>
        </div>
    </div>
</div>

<!-- Estadísticas Rápidas -->
<div class="row mb-4">
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-warning">
            <div class="card-body text-center py-3">
                <h4 class="text-warning mb-0">{{ $solicitudes->count() }}</h4>
                <small class="text-muted">Total</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-primary">
            <div class="card-body text-center py-3">
                <h4 class="text-primary mb-0">{{ $solicitudes->where('estatus', 'pendiente')->count() }}</h4>
                <small class="text-muted">Pendientes</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-success">
            <div class="card-body text-center py-3">
                <h4 class="text-success mb-0">{{ $solicitudes->where('estatus', 'aprobada')->count() }}</h4>
                <small class="text-muted">Aprobadas</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-danger">
            <div class="card-body text-center py-3">
                <h4 class="text-danger mb-0">{{ $solicitudes->where('estatus', 'rechazada')->count() }}</h4>
                <small class="text-muted">Rechazadas</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-info">
            <div class="card-body text-center py-3">
                <h4 class="text-info mb-0">{{ $solicitudes->unique('especialidad')->count() }}</h4>
                <small class="text-muted">Especialidades</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-secondary">
            <div class="card-body text-center py-3">
                <h4 class="text-secondary mb-0">{{ $solicitudes->unique('semestre')->count() }}</h4>
                <small class="text-muted">Semestres</small>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="estatus" class="form-label">Estatus</label>
                <select name="estatus" id="estatus" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los estatus</option>
                    <option value="pendiente" {{ request('estatus') == 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                    <option value="aprobada" {{ request('estatus') == 'aprobada' ? 'selected' : '' }}>✅ Aprobada</option>
                    <option value="rechazada" {{ request('estatus') == 'rechazada' ? 'selected' : '' }}>❌ Rechazada</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="semestre" class="form-label">Semestre</label>
                <select name="semestre" id="semestre" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los semestres</option>
                    @for($i = 1; $i <= 6; $i++)
                    <option value="{{ $i }}" {{ request('semestre') == $i ? 'selected' : '' }}>
                        {{ $i }}° Semestre
                    </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label for="especialidad" class="form-label">Especialidad</label>
                <select name="especialidad" id="especialidad" class="form-select" onchange="this.form.submit()">
                    <option value="">Todas las especialidades</option>
                    <option value="Programación" {{ request('especialidad') == 'Programación' ? 'selected' : '' }}>Programación</option>
                    <option value="Contabilidad" {{ request('especialidad') == 'Contabilidad' ? 'selected' : '' }}>Contabilidad</option>
                    <option value="Administración" {{ request('especialidad') == 'Administración' ? 'selected' : '' }}>Administración</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    @if(request()->anyFilled(['estatus', 'semestre', 'especialidad']))
                    <a href="{{ route('solicitudes.index') }}" class="btn btn-outline-secondary">❌ Limpiar</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Solicitudes -->
<div class="card">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">📝 Lista de Solicitudes de Ingreso</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="80">ID</th>
                        <th>Solicitante</th>
                        <th>Contacto</th>
                        <th>Información Académica</th>
                        <th>Estatus</th>
                        <th>Fecha</th>
                        <th width="150" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($solicitudes as $solicitud)
                    <tr>
                        <td class="fw-bold">#{{ $solicitud->id }}</td>
                        <td>
                            <strong>{{ $solicitud->nombre_completo }}</strong>
                        </td>
                        <td>
                            <small>
                                📧 {{ $solicitud->email }}<br>
                                📞 {{ $solicitud->telefono }}
                            </small>
                        </td>
                        <td>
                            <small>
                                <strong>Semestre:</strong> {{ $solicitud->semestre }}°<br>
                                <strong>Especialidad:</strong> {{ $solicitud->especialidad }}<br>
                                <strong>Turno:</strong> 
                                @if($solicitud->turno == 'matutino')
                                    <span class="badge bg-primary">🌅 Matutino</span>
                                @else
                                    <span class="badge bg-warning">🌇 Vespertino</span>
                                @endif
                            </small>
                        </td>
                        <td>
                            @if($solicitud->estatus == 'pendiente')
                                <span class="badge bg-warning fs-6">⏳ Pendiente</span>
                            @elseif($solicitud->estatus == 'aprobada')
                                <span class="badge bg-success fs-6">✅ Aprobada</span>
                                @if($solicitud->validador)
                                    <br><small>Por: {{ $solicitud->validador->nombre_completo }}</small>
                                @endif
                            @else
                                <span class="badge bg-danger fs-6">❌ Rechazada</span>
                                @if($solicitud->validador)
                                    <br><small>Por: {{ $solicitud->validador->nombre_completo }}</small>
                                @endif
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $solicitud->created_at->format('d/m/Y') }}<br>
                                <em>{{ $solicitud->created_at->diffForHumans() }}</em>
                            </small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('solicitudes.show', $solicitud) }}" class="btn btn-outline-primary" title="Ver">
                                    👁️
                                </a>
                                @if($solicitud->estatus == 'pendiente')
                                <form action="{{ route('solicitudes.aprobar', $solicitud) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success" 
                                            title="Aprobar"
                                            onclick="return confirm('¿Estás seguro de APROBAR la solicitud de {{ $solicitud->nombre_completo }}?')">
                                        ✅
                                    </button>
                                </form>
                                <form action="{{ route('solicitudes.rechazar', $solicitud) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger" 
                                            title="Rechazar"
                                            onclick="return confirm('¿Estás seguro de RECHAZAR la solicitud de {{ $solicitud->nombre_completo }}?')">
                                        ❌
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <h5>No se encontraron solicitudes</h5>
                                <p>Intenta con otros filtros de búsqueda</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Mostrando {{ $solicitudes->count() }} solicitudes
            </small>
            @if($solicitudes->where('estatus', 'pendiente')->count() > 0)
            <small class="text-warning">
                ⚠️ {{ $solicitudes->where('estatus', 'pendiente')->count() }} solicitudes pendientes de revisión
            </small>
            @endif
        </div>
    </div>
</div>

<!-- Información para Administradores -->
@if(Auth::user()->esAdministrador() && $solicitudes->where('estatus', 'pendiente')->count() > 0)
<div class="alert alert-warning mt-4">
    <h6>💡 Información para Administradores</h6>
    <p class="mb-0">
        Tienes <strong>{{ $solicitudes->where('estatus', 'pendiente')->count() }} solicitudes pendientes</strong> de revisión. 
        Recuerda que al aprobar una solicitud, deberás crear manualmente el usuario correspondiente en el sistema.
    </p>
</div>
@endif

<style>
.table th {
    border-top: none;
    font-weight: 600;
}
</style>
@endsection