@extends('layouts.app')

@section('title', 'Gestión de Usuarios - Administrador')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-primary">👥 Gestión de Usuarios</h1>
            <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
                ➕ Nuevo Usuario
            </a>
        </div>
    </div>
</div>

<!-- Estadísticas Rápidas -->
<div class="row mb-4">
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-primary">
            <div class="card-body text-center py-3">
                <h4 class="text-primary mb-0">{{ $usuarios->count() }}</h4>
                <small class="text-muted">Total</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-success">
            <div class="card-body text-center py-3">
                <h4 class="text-success mb-0">{{ $usuarios->where('rol', 'administrador')->count() }}</h4>
                <small class="text-muted">Administradores</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-warning">
            <div class="card-body text-center py-3">
                <h4 class="text-warning mb-0">{{ $usuarios->where('rol', 'profesor')->count() }}</h4>
                <small class="text-muted">Profesores</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-info">
            <div class="card-body text-center py-3">
                <h4 class="text-info mb-0">{{ $usuarios->where('rol', 'alumno')->count() }}</h4>
                <small class="text-muted">Alumnos</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-success">
            <div class="card-body text-center py-3">
                <h4 class="text-success mb-0">{{ $usuarios->where('estatus', 'activo')->count() }}</h4>
                <small class="text-muted">Activos</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-danger">
            <div class="card-body text-center py-3">
                <h4 class="text-danger mb-0">{{ $usuarios->where('estatus', 'pendiente')->count() }}</h4>
                <small class="text-muted">Pendientes</small>
            </div>
        </div>
    </div>
</div>

<!-- Filtros y Búsqueda -->
<div class="card mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="rol" class="form-label">Filtrar por Rol</label>
                <select name="rol" id="rol" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los roles</option>
                    <option value="administrador" {{ request('rol') == 'administrador' ? 'selected' : '' }}>Administradores</option>
                    <option value="profesor" {{ request('rol') == 'profesor' ? 'selected' : '' }}>Profesores</option>
                    <option value="alumno" {{ request('rol') == 'alumno' ? 'selected' : '' }}>Alumnos</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="estatus" class="form-label">Filtrar por Estatus</label>
                <select name="estatus" id="estatus" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los estatus</option>
                    <option value="activo" {{ request('estatus') == 'activo' ? 'selected' : '' }}>Activos</option>
                    <option value="pendiente" {{ request('estatus') == 'pendiente' ? 'selected' : '' }}>Pendientes</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="search" class="form-label">Buscar</label>
                <div class="input-group">
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Nombre o email..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-primary">🔍</button>
                    @if(request()->hasAny(['rol', 'estatus', 'search']))
                    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">❌</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Usuarios -->
<div class="card">
    <div class="card-header bg-light">
        <h5 class="mb-0">Lista de Usuarios Registrados</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="50">ID</th>
                        <th>Nombre Completo</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estatus</th>
                        <th>Fecha Registro</th>
                        <th width="150" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                    <tr>
                        <td class="fw-bold">#{{ $usuario->id }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-primary text-white me-3">
                                    {{ strtoupper(substr($usuario->nombre_completo, 0, 1)) }}
                                </div>
                                <div>
                                    <strong>{{ $usuario->nombre_completo }}</strong>
                                </div>
                            </div>
                        </td>
                        <td>{{ $usuario->email }}</td>
                        <td>
                            @if($usuario->rol == 'administrador')
                                <span class="badge bg-primary">👨‍💼 Administrador</span>
                            @elseif($usuario->rol == 'profesor')
                                <span class="badge bg-warning">👨‍🏫 Profesor</span>
                            @else
                                <span class="badge bg-info">🎓 Alumno</span>
                            @endif
                        </td>
                        <td>
                            @if($usuario->estatus == 'activo')
                                <span class="badge bg-success">✅ Activo</span>
                            @else
                                <span class="badge bg-warning">⏳ Pendiente</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $usuario->created_at->format('d/m/Y') }}
                            </small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('usuarios.show', $usuario) }}" class="btn btn-outline-primary" title="Ver">
                                    👁️
                                </a>
                                <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-outline-warning" title="Editar">
                                    ✏️
                                </a>
                                <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" 
                                            title="Eliminar"
                                            onclick="return confirm('¿Estás seguro de eliminar a {{ $usuario->nombre_completo }}?')">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <h5>No se encontraron usuarios</h5>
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
                Mostrando {{ $usuarios->count() }} usuarios
            </small>
            @if($usuarios->count() > 0)
            <small class="text-muted">
                Última actualización: {{ now()->format('d/m/Y H:i') }}
            </small>
            @endif
        </div>
    </div>
</div>

<!-- Botón de acción flotante -->
<div class="position-fixed bottom-0 end-0 m-4">
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary btn-lg rounded-circle shadow" 
       style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
        <span style="font-size: 1.5rem;">+</span>
    </a>
</div>

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
.table th {
    border-top: none;
    font-weight: 600;
}
</style>
@endsection