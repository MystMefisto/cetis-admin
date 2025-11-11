@extends('layouts.app')

@section('title', 'Dashboard - Profesor')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-success">👨‍🏫 Panel del Profesor</h1>
            <div class="badge bg-success fs-6">Profesor</div>
        </div>
        <p class="text-muted">Bienvenido, {{ Auth::user()->nombre_completo }}</p>
    </div>
</div>

<!-- Información del Profesor -->
<div class="row mb-5">
    <div class="col-md-6 mb-4">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">📊 Mis Estadísticas</h5>
            </div>
            <div class="card-body">
                @php
                    $misHorarios = \App\Models\Horario::where('profesor', Auth::user()->nombre_completo)->get();
                    $misGrupos = $misHorarios->unique('grupo_id')->count();
                    $misMaterias = $misHorarios->unique('materia')->count();
                @endphp
                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-success">{{ $misHorarios->count() }}</h4>
                        <small class="text-muted">Horarios</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-primary">{{ $misGrupos }}</h4>
                        <small class="text-muted">Grupos</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-warning">{{ $misMaterias }}</h4>
                        <small class="text-muted">Materias</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">🚀 Acciones Disponibles</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('horarios.index') }}" class="btn btn-outline-success">📅 Ver Mis Horarios</a>
                    <a href="{{ route('anuncios.create') }}" class="btn btn-outline-primary">📢 Publicar Anuncio</a>
                    <a href="{{ route('anuncios.index') }}" class="btn btn-outline-info">👀 Ver Mis Anuncios</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Horarios del Profesor -->
@if($misHorarios->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">📅 Mis Horarios de Esta Semana</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Día</th>
                                <th>Materia</th>
                                <th>Grupo</th>
                                <th>Horario</th>
                                <th>Aula</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($misHorarios->sortBy('hora_inicio') as $horario)
                            <tr>
                                <td><strong>{{ ucfirst($horario->dia_semana) }}</strong></td>
                                <td>{{ $horario->materia }}</td>
                                <td>
                                    @if($horario->grupo)
                                        {{ $horario->grupo->nombre }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}</td>
                                <td>{{ $horario->aula }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <div class="text-muted mb-3" style="font-size: 3rem;">📅</div>
                <h5 class="text-muted">No tienes horarios asignados</h5>
                <p class="text-muted">Contacta con administración para asignarte horarios.</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection