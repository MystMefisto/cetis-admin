@extends('layouts.app')

@section('title', 'Editar ' . ucfirst($contenido->seccion))

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <!-- Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('contenido.index') }}">Gestión de Contenido</a></li>
                            <li class="breadcrumb-item active">Editar {{ ucfirst($contenido->seccion) }}</li>
                        </ol>
                    </nav>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h3 mb-0">
                                <i class="fas fa-edit text-warning me-2"></i>
                                Editar {{ ucfirst($contenido->seccion) }}
                            </h1>
                            <p class="text-muted mb-0">
                                Actualiza el contenido de la página de {{ $contenido->seccion }}
                            </p>
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('contenido.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Volver
                            </a>
                            <a href="{{ route($contenido->seccion) }}" 
                               class="btn btn-outline-primary" 
                               target="_blank">
                                <i class="fas fa-eye me-1"></i> Ver Pública
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alertas -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Por favor corrige los siguientes errores:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <!-- Información de la Sección -->
            <div class="card mb-4">
                <div class="card-header 
                    @if($contenido->seccion == 'mision') bg-primary text-white
                    @elseif($contenido->seccion == 'vision') bg-success text-white
                    @else bg-info text-white
                    @endif">
                    <h5 class="mb-0">
                        <i class="fas 
                            @if($contenido->seccion == 'mision') fa-bullseye
                            @elseif($contenido->seccion == 'vision') fa-eye
                            @else fa-address-book
                            @endif me-2"></i>
                        {{ ucfirst($contenido->seccion) }} - Información Actual
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Sección:</strong><br>
                            <span class="badge 
                                @if($contenido->seccion == 'mision') bg-primary
                                @elseif($contenido->seccion == 'vision') bg-success
                                @else bg-info
                                @endif">
                                {{ ucfirst($contenido->seccion) }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <strong>Última actualización:</strong><br>
                            @if($contenido->updated_at)
                                {{ $contenido->updated_at->format('d/m/Y \\a \\l\\a\\s h:i A') }}
                            @else
                                <span class="text-muted">Nunca actualizado</span>
                            @endif
                        </div>
                    </div>
                    @if($contenido->actualizador)
                    <div class="row mt-2">
                        <div class="col-12">
                            <strong>Último editor:</strong><br>
                            {{ $contenido->actualizador->nombre_completo }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Formulario de Edición -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-pencil-alt me-2"></i>Editor de Contenido
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('contenido.update', $contenido) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Campo de Contenido -->
                        <div class="mb-4">
                            <label for="contenido" class="form-label">
                                <strong>Contenido de {{ ucfirst($contenido->seccion) }}</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('contenido') is-invalid @enderror" 
                                      id="contenido" 
                                      name="contenido" 
                                      rows="12" 
                                      placeholder="Escribe aquí el contenido de la página de {{ $contenido->seccion }}..."
                                      required>{{ old('contenido', $contenido->contenido) }}</textarea>
                            @error('contenido')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            
                            <!-- Tips de Formato -->
                            <div class="form-text">
                                <strong>Tips de formato:</strong>
                                <ul class="mb-0 mt-1 small">
                                    <li>Usa <strong>saltos de línea</strong> para separar párrafos</li>
                                    <li>Puedes incluir <strong>información de contacto</strong> en la sección correspondiente</li>
                                    <li>Los cambios se reflejarán <strong>inmediatamente</strong> en el sitio público</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Vista Previa Rápida -->
                        <div class="mb-4">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white py-2">
                                    <h6 class="mb-0">
                                        <i class="fas fa-eye me-2"></i>Vista Previa
                                    </h6>
                                </div>
                                <div class="card-body bg-light">
                                    <div id="vista-previa" class="small">
                                        @if($contenido->contenido)
                                            {!! nl2br(e($contenido->contenido)) !!}
                                        @else
                                            <span class="text-muted">El contenido aparecerá aquí...</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('contenido.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i> Cancelar
                                </a>
                            </div>
                            <div class="btn-group">
                                <button type="button" class="btn btn-outline-warning" onclick="resetForm()">
                                    <i class="fas fa-undo me-1"></i> Restablecer
                                </button>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-1"></i> Actualizar {{ ucfirst($contenido->seccion) }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Ejemplos por Sección -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>Ejemplos para {{ ucfirst($contenido->seccion) }}
                    </h6>
                </div>
                <div class="card-body">
                    @if($contenido->seccion == 'mision')
                    <p class="mb-2"><strong>Ejemplo de Misión:</strong></p>
                    <pre class="bg-light p-3 rounded small">Formar profesionales técnicos competentes e innovadores en las áreas de Programación, Contabilidad y Administración, comprometidos con el desarrollo tecnológico y social de México, a través de una educación integral de calidad que promueva valores éticos y el aprendizaje continuo.</pre>
                    
                    @elseif($contenido->seccion == 'vision')
                    <p class="mb-2"><strong>Ejemplo de Visión:</strong></p>
                    <pre class="bg-light p-3 rounded small">Ser una institución educativa líder y reconocida a nivel nacional por la excelencia académica en la formación de técnicos profesionales, contribuyendo al desarrollo económico y social del país mediante la preparación de egresados altamente capacitados, innovadores y comprometidos con su comunidad.</pre>
                    
                    @else
                    <p class="mb-2"><strong>Ejemplo de Contacto:</strong></p>
                    <pre class="bg-light p-3 rounded small">Dirección: Av. Educación Técnica #123, Col. Centro, Ciudad de México, CP 06000

Teléfono: (55) 1234-5678
Email: contacto@escuela.com

Horario de Atención:
Lunes a Viernes: 8:00 AM - 6:00 PM
Sábados: 9:00 AM - 2:00 PM

Síguenos en redes sociales:
Facebook: @EscuelaTecnica
Twitter: @EscuelaTec
Instagram: @escuela_tecnica</pre>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos adicionales -->
<style>
.breadcrumb {
    background-color: transparent;
    padding: 0;
    margin-bottom: 1rem;
}
.card {
    border: 1px solid #e3e6f0;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}
#vista-previa {
    line-height: 1.6;
    white-space: pre-wrap;
}
pre {
    white-space: pre-wrap;
    font-family: inherit;
}
</style>

<!-- Scripts para funcionalidad -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('contenido');
    const vistaPrevia = document.getElementById('vista-previa');
    
    // Actualizar vista previa en tiempo real
    textarea.addEventListener('input', function() {
        if (this.value.trim() === '') {
            vistaPrevia.innerHTML = '<span class="text-muted">El contenido aparecerá aquí...</span>';
        } else {
            vistaPrevia.textContent = this.value;
        }
    });
});

// Función para restablecer formulario
function resetForm() {
    if (confirm('¿Restablecer el contenido a su valor original?')) {
        document.querySelector('form').reset();
        document.getElementById('vista-previa').textContent = '{{ $contenido->contenido }}';
    }
}
</script>
@endsection