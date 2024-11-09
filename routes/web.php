<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\ProyectoController;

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

//menu
Route::get('home', function () {
    return view('home');
})->middleware(['auth', 'verified'])->name('home');

//consultas
Route::get('/gestion_consultas_a', [ConsultaController::class, 'index'])->name('gestion_consultas_a');
Route::post('/consultas/eliminar', [ConsultaController::class, 'eliminar'])->name('consultas.eliminar');
Route::get('/consulta/{id}/responder', [ConsultaController::class, 'mostrarRespuesta'])->name('consulta.responder');

//cotizaciones
Route::get('/gestion_cotizaciones', [CotizacionController::class, 'index'])->name('gestion_cotizaciones');
Route::get('/cotizaciones/create', [CotizacionController::class, 'create'])->name('cotizaciones.create');
Route::get('/cotizaciones/{id}', [CotizacionController::class, 'show'])->name('cotizaciones.show');

//proyecto
Route::get('/gestion_proyectos', [ProyectoController::class, 'index'])->name('gestion_proyectos');
Route::get('/proyectos/create', [ProyectoController::class, 'create'])->name('proyectos.create');
Route::get('/proyectos/{id}', [ProyectoController::class, 'show'])->name('proyectos.show');
Route::post('/proyectos/eliminar', [ProyectoController::class, 'eliminar'])->name('proyectos.eliminar');

//agregado por laravel
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
