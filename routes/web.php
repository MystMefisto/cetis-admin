<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\AnuncioController;
use App\Http\Controllers\ContenidoController;

// =============================================
// RUTAS PÚBLICAS
// =============================================
// RUTAS PÚBLICAS (tus rutas existentes)
Route::get('/', [ContenidoController::class, 'inicio'])->name('inicio');
Route::get('/mision', [ContenidoController::class, 'mision'])->name('mision');
Route::get('/vision', [ContenidoController::class, 'vision'])->name('vision');
Route::get('/contacto', [ContenidoController::class, 'contacto'])->name('contacto');

// RUTAS DE ADMINISTRACIÓN (nuevas - agregar estas)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/contenido', [ContenidoController::class, 'index'])->name('contenido.index');
    Route::get('/admin/contenido/{contenido}/edit', [ContenidoController::class, 'edit'])->name('contenido.edit');
    Route::put('/admin/contenido/{contenido}', [ContenidoController::class, 'update'])->name('contenido.update');
});


Route::get('/anuncios-publicos', [AnuncioController::class, 'publicos'])->name('anuncios.publicos');

// Rutas de autenticación
Auth::routes();

// =============================================
// RUTAS PROTEGIDAS POR ROL
// =============================================

// Solo Administradores
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('grupos', GrupoController::class);
    Route::resource('solicitudes', SolicitudController::class);
    Route::post('/solicitudes/{solicitud}/aprobar', [SolicitudController::class, 'aprobar'])->name('solicitudes.aprobar');
    Route::post('/solicitudes/{solicitud}/rechazar', [SolicitudController::class, 'rechazar'])->name('solicitudes.rechazar');
    Route::resource('contenido', ContenidoController::class)->except(['create', 'show']);
});

// Administradores y Profesores
// RUTA CREATE PRIMERO - Fuera del grupo pero con middleware
Route::get('/anuncios/create', [AnuncioController::class, 'create'])
    ->name('anuncios.create')
    ->middleware(['auth', 'admin', 'profesor']);

// Otras rutas públicas
Route::get('/anuncios', [AnuncioController::class, 'index'])->name('anuncios.index');
Route::get('/anuncios/publicos', [AnuncioController::class, 'publicos'])->name('anuncios.publicos');

// Ruta con parámetro (¡DESPUÉS de las rutas específicas!)
Route::get('/anuncios/{anuncio}', [AnuncioController::class, 'show'])->name('anuncios.show');

// Rutas PROTEGIDAS (solo admin y profesor)
Route::middleware(['auth', 'admin', 'profesor'])->group(function () {
    Route::post('/anuncios', [AnuncioController::class, 'store'])->name('anuncios.store');
    Route::get('/anuncios/{anuncio}/edit', [AnuncioController::class, 'edit'])->name('anuncios.edit');
    Route::put('/anuncios/{anuncio}', [AnuncioController::class, 'update'])->name('anuncios.update');
    Route::delete('/anuncios/{anuncio}', [AnuncioController::class, 'destroy'])->name('anuncios.destroy');
    Route::post('/anuncios/{anuncio}/activar', [AnuncioController::class, 'activar'])->name('anuncios.activar');
    Route::post('/anuncios/{anuncio}/desactivar', [AnuncioController::class, 'desactivar'])->name('anuncios.desactivar');
});

// Horarios - Acceso para todos los usuarios autenticados
Route::middleware(['auth'])->group(function () {
    Route::get('/horarios', [HorarioController::class, 'index'])->name('horarios.index');
    Route::get('/horarios/{horario}', [HorarioController::class, 'show'])->name('horarios.show');
    Route::get('/grupos/{grupo}/horarios', [HorarioController::class, 'porGrupo'])->name('horarios.por-grupo');
});

// Horarios - SOLO admin y profesores pueden crear/editar
Route::middleware(['auth', 'admin', 'profesor'])->group(function () {
    Route::get('/horarios/create', [HorarioController::class, 'create'])->name('horarios.create');
    Route::post('/horarios', [HorarioController::class, 'store'])->name('horarios.store');
    Route::get('/horarios/{horario}/edit', [HorarioController::class, 'edit'])->name('horarios.edit');
    Route::put('/horarios/{horario}', [HorarioController::class, 'update'])->name('horarios.update');
});

// Horarios - SOLO admin puede eliminar
Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/horarios/{horario}', [HorarioController::class, 'destroy'])->name('horarios.destroy');
});

// Ruta pública para crear solicitudes (sin auth requerida)
Route::resource('solicitudes', SolicitudController::class)->only(['create', 'store']);

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Ruta para login (si no la tienes)
Route::get('/login', function () {
    return view('auth.login'); // Asegúrate de tener esta vista
})->name('login');