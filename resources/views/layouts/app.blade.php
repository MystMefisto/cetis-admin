<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema Escolar')</title>
    
    <!-- Bootstrap CSS via CDN (solución temporal) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: box-shadow 0.3s ease;
            border: none;
        }
        .card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .footer {
            margin-top: auto;
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <!-- Navbar Responsive -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('inicio') }}">
                CETIS 79 - Sistema Escolar
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('inicio') }}">Inicio</a>
                    </li>
                    
                    @auth
                        <!-- Menú para usuarios LOGUEADOS -->
                        @if(auth()->user()->rol === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('usuarios.index') }}">Usuarios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('grupos.index') }}">Grupos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('horarios.index') }}">Horarios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('anuncios.index') }}">Anuncios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('solicitudes.index') }}">Solicitudes</a>
                        </li>
                        @else
                        <!-- Menú para profesores y alumnos -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('anuncios.publicos') }}">Anuncios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('horarios.index') }}">Horarios</a>
                        </li>
                        @endif
                    @else
                        <!-- Menú para usuarios NO logueados -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('anuncios.publicos') }}">Anuncios Públicos</a>
                        </li>
                    @endauth
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <!-- USUARIO LOGUEADO: Dropdown con logout -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown"
                               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                👤 {{ auth()->user()->nombre }}
                                <small class="ms-1 opacity-75">({{ auth()->user()->rol }})</small>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('usuarios.show', auth()->user()) }}">
                                        <span class="me-2">👤</span>Mi Perfil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                        @csrf
                                        <a class="dropdown-item text-danger" href="#" 
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <span class="me-2">🚪</span>Cerrar Sesión
                                        </a>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <!-- USUARIO NO LOGUEADO: Opciones de login y registro -->
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light btn-sm me-2" href="{{ route('solicitudes.create') }}">
                                📝 Solicitar Ingreso
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                🔑 Iniciar Sesión
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="container my-4">
        <!-- Mensajes de éxito/error -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                ❌ {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Contenido de cada página -->
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>CETIS 79</h5>
                    <p class="mb-0">Gestión académica integral</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personalizados -->
    @yield('scripts')
</body>
</html>