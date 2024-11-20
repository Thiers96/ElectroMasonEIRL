<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\RespuestaController;
use App\Http\Controllers\UserController;
// Middleware para rol de administrador
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return redirect()->route('login');
});

//login
Route::get('/login', function () {
    return view('login');
})->name('login');

//registro
Route::get('/register', function () {
    return view('register');
})->name('register');

// Rutas accesibles por administradores y clientes para ver las respuestas
Route::middleware(['auth', 'verified'])->group(function () {
    // respuesta
    Route::get('/respuesta/{id}', [RespuestaController::class, 'show'])->name('respuesta.show');
});

// Agregamos un middleware que verifica si el usuario tiene el rol de administrador
Route::middleware(['auth', 'verified', RoleMiddleware::class . ':1'])->group(function () {
    // menu
    Route::get('home', function () {
        return view('home');
    })->name('home');

    // Usuarios
    Route::get('/gestion_usuarios', [UserController::class, 'index'])->name('gestion_usuarios');
    Route::post('/usuarios/eliminar', [UserController::class, 'eliminar'])->name('usuarios.eliminar');

    // consultas
    Route::get('/gestion_consultas_a', [ConsultaController::class, 'index'])->name('gestion_consultas_a');
    Route::post('/consulta/eliminar', [ConsultaController::class, 'eliminar'])->name('consulta.eliminar');
    Route::get('/consulta/{id}/responder', [ConsultaController::class, 'mostrarRespuesta'])->name('consulta.responder');

    //respuestas
    Route::post('/respuesta/store/{consultaId}', [RespuestaController::class, 'store'])->name('respuesta.store');

    // cotizaciones
    // Rutas para la gestión de cotizaciones (lista principal)
    Route::get('/gestion_cotizaciones', [CotizacionController::class, 'index'])->name('gestion_cotizaciones');
    // Rutas para creación, eliminación y edición de cotizaciones
    Route::get('/cotizaciones/create', [CotizacionController::class, 'create'])->name('cotizaciones.create');
    // Ruta para mostrar una cotización específica (debe ir después de 'create')
    Route::get('/cotizaciones/{id}', [CotizacionController::class, 'show'])->name('cotizaciones.show');
    // Rutas para guardar y gestionar cotizaciones
    Route::post('/guardar-cotizacion', [CotizacionController::class, 'store']);
    Route::post('/cotizaciones/asignar', [CotizacionController::class, 'asignar'])->name('cotizaciones.asignar');
    // Rutas para agregar materiales y mano de obra a la cotización
    Route::post('/agregar-material', [CotizacionController::class, 'agregarMaterial']);
    Route::post('/agregar-mano-obra', [CotizacionController::class, 'agregarManoObra']);
    // Ruta para obtener el valor de un material específico (específica por id)
    Route::get('/obtener-valor-material/{id}', [CotizacionController::class, 'obtenerValorMaterial']);
    // Ruta para generar el PDF de la cotización
    Route::post('/generar-pdf', [CotizacionController::class, 'generarPDF'])->name('generar.pdf');
    //eliminar cotizacion
    Route::post('/cotizacion/eliminar', [CotizacionController::class, 'eliminar'])->name('cotizacion.eliminar');

    // proyecto
    Route::get('/gestion_proyectos', [ProyectoController::class, 'index'])->name('gestion_proyectos');
    Route::get('/proyectos/create', [ProyectoController::class, 'create'])->name('proyectos.create');
    Route::get('/proyectos/{id}', [ProyectoController::class, 'show'])->name('proyectos.show');
    // Ruta para almacenar un nuevo proyecto
    Route::post('/proyectos/store', [ProyectoController::class, 'store'])->name('proyectos.store');
    Route::get('/proyectos/{id}/estado', [ProyectoController::class, 'cambiarEstado'])->name('proyecto.estado');
    Route::get('/proyectos/{id}/edit', [ProyectoController::class, 'edit'])->name('proyectos.edit');
    Route::put('/proyectos/{id}/update', [ProyectoController::class, 'update'])->name('proyectos.update');
    Route::post('/proyectos/eliminar', [ProyectoController::class, 'eliminar'])->name('proyectos.eliminar');
    Route::delete('/proyectos/{proyecto}/adjuntos/{index}', [ProyectoController::class, 'removeAdjunto'])->name('proyectos.remove_adjunto');
});

// Agregamos un middleware que verifica si el usuario tiene el rol de cliente
Route::middleware(['auth', 'verified', RoleMiddleware::class . ':2'])->group(function () {
    // menu
    Route::get('home_c', function () {
        return view('home_c');
    })->name('home_c');

    // consultas
    Route::get('/gestion_consultas_user', [ConsultaController::class, 'index'])->name('gestion_consultas_user');
    Route::get('/consulta/create', [ConsultaController::class, 'create'])->name('consultas.create');
    Route::post('/consulta/eliminar', [ConsultaController::class, 'eliminar'])->name('consulta.eliminar');
    Route::post('/consulta/store', [ConsultaController::class, 'store'])->name('consultas.store');

    // proyectos
    Route::get('/gestion_proyectos_user', [ProyectoController::class, 'index'])->name('gestion_proyectos_user');
    Route::get('/proyecto/{id}/ver', [ProyectoController::class, 'showCliente'])->name('proyectos.ver_cliente');
    Route::get('/proyecto/{id}', [ProyectoController::class, 'show'])->name('proyectos.show_user');
});

//agregado por laravel
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use Barryvdh\DomPDF\Facade\Pdf;


Route::get('/test-pdf', function () {
    $pdf = Pdf::loadHTML('<h1>PDF de prueba</h1>');
    return $pdf->stream('test.pdf');
});

require __DIR__ . '/auth.php';
