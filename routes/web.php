<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultaController;

//login
Route::get('/login', function () {
    return view('login');
})->name('login');

//registro
Route::get('/register', function () {
    return view('register');
})->name('register');

//menu
Route::get('home' ,function (){
    return view('home');
})->middleware(['auth', 'verified'])->name('home');

//consultas
Route::get('/consultas', [ConsultaController::class, 'index'])->name('consultas');
Route::post('/consultas/eliminar', [ConsultaController::class, 'eliminar'])->name('consultas.eliminar');



//agregado por laravel
/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
