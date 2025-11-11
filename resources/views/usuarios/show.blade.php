@extends('layouts.app')

@section('title', 'Detalle de Usuario - ' . $usuario->nombre_completo)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Volver a la lista
                </a>
                <h1 class="h3 text-primary mb-0">👤 Detalle de Usuario</h1>
            </div>
            <div class="btn-group">
                <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning">
                    ✏️ Editar
                </a>
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                    📋 Lista
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Información Principal -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">📋 Información Personal</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Nombre Completo:</strong>
                        <p class="fs-5">{{ $usuario->nombre_completo }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Email:</strong>
                        <p class="fs-5">{{ $usuario->email }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Rol:</strong>
                        <p>
                            @if($usuario->rol == 'administrador')
                                <span class="badge bg-primary fs-6">👨‍💼 Administrador</span>
                            @elseif($usuario->rol == 'profesor')
                                <span class="badge bg-warning fs-6">👨‍🏫 Profesor</span>
                            @else
                                <span class="badge bg-info fs-6">🎓 Alumno</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Estatus:</strong>
                        <p>
                            @if($usuario->estatus == 'activo')
                                <span class="badge bg-success fs-6">✅ Activo</span>
                            @else
                                <span class="badge bg-warning fs-6">⏳ Pendiente</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Fecha de Registro:</strong>
                        <p>{{ $usuario->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Última Actualización:</strong>
                        <p>{{ $usuario->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas según el rol -->
        @if($usuario->esAdministrador())
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">📊 Actividad como Administrador</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-primary">{{ $usuario->anuncios->count() }}</h4>
                        <small class="text-muted">Anuncios Publicados</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-success">{{ $usuario->solicitudesValidadas->count() }}</h4>
                        <small class="text-muted">Solicitudes Validadas</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-info">{{ $usuario->contenidosActualizados->count() }}</h4>
                        <small class="text-muted">Contenidos Actualizados</small>
                    </div>
                </div>
            </div>
        </div>
        @elseif($usuario->esProfesor())
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">📚 Actividad como Profesor</h5>
            </div>
            <div class="card-body">
                @php
                    $horariosProfesor = \App\Models\Horario::where('profesor', $usuario->nombre_completo)->get();
                    $gruposImpartidos = $horariosProfesor->unique('grupo_id')->count();
                    $materiasImpartidas = $horariosProfesor->unique('materia')->count();
                @endphp
                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-warning">{{ $horariosProfesor->count() }}</h4>
                        <small class="text-muted">Horarios Asignados</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-primary">{{ $gruposImpartidos }}</h4>
                        <small class="text-muted">Grupos</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-success">{{ $materiasImpartidas }}</h4>
                        <small class="text-muted">Materias</small>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">🎓 Información de Alumno</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-0">Información académica del alumno aparecerá aquí cuando se implemente el sistema de grupos y calificaciones.</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar con Acciones e Información Adicional -->
    <div class="col-md-4">
        <!-- Avatar y Resumen -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="avatar-circle-lg bg-primary text-white mx-auto mb-3">
                    {{ strtoupper(substr($usuario->nombre_completo, 0, 1)) }}
                </div>
                <h5 class="card-title">{{ $usuario->nombre_completo }}</h5>
                <p class="text-muted">{{ $usuario->email }}</p>
                
                <div class="d-grid gap-2">
                    <a href="mailto:{{ $usuario->email }}" class="btn btn-outline-primary">
                        📧 Enviar Email
                    </a>
                </div>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">⚡ Acciones Rápidas</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning">
                        ✏️ Editar Usuario
                    </a>
                    
                    @if($usuario->estatus == 'pendiente')
                    <form action="{{ route('usuarios.update', $usuario) }}" method="POST" class="d-grid">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="estatus" value="activo">
                        <button type="submit" class="btn btn-success">
                            ✅ Activar Usuario
                        </button>
                    </form>
                    @endif

                    @if($usuario->id != Auth::id())
                    <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" 
                                onclick="return confirm('¿Estás seguro de eliminar a {{ $usuario->nombre_completo }}? Esta acción no se puede deshacer.')">
                            🗑️ Eliminar Usuario
                        </button>
                    </form>
                    @else
                    <button class="btn btn-outline-secondary" disabled>
                        ❌ No puedes eliminarte a ti mismo
                    </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Información del Sistema -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">ℹ️ Información del Sistema</h6>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>ID:</strong> {{ $usuario->id }}<br>
                    <strong>Creado:</strong> {{ $usuario->created_at->diffForHumans() }}<br>
                    <strong>Actualizado:</strong> {{ $usuario->updated_at->diffForHumans() }}
                </small>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle-lg {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 24px;
}
</style>
@endsection