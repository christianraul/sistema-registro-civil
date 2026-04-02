<?php

use Illuminate\Support\Facades\Route;
//Incluir controladore de login
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Registrador\DashboardController as RegistradorDashboard;
use App\Http\Controllers\Registrador\PersonaController;
use App\Http\Controllers\Registrador\NacimientoController;
use App\Http\Controllers\Admin\PersonalController;


Route::get('/', function () {
    return redirect('/login');
});



Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.submit');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Ruta para el dashboard del admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
     // LISTA DE PERSONALES
    Route::get('/usuarios', [PersonalController::class, 'index'])
    ->name('usuarios.index');
    // CREAR PERSONAL
    Route::post('/usuarios', [PersonalController::class, 'store'])
        ->name('usuarios.store');
    // editar PERSONAL
    Route::put('/usuarios/{id}', [PersonalController::class, 'update'])
        ->name('usuarios.update');
    // mostrar datos
    Route::get('/usuarios/{id}/edit', [PersonalController::class, 'getDatos'])
        ->name('usuarios.getDatos');
    // CREAR REGISTRADOR
    Route::post('/usuarios', [UsuarioController::class, 'store'])
    ->name('usuarios.store');

    // editar
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])
      ->name('usuarios.update');

    // eliminar
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])
      ->name('usuarios.destroy');

});

Route::middleware(['auth','rol:Registrador'])->prefix('registrador')->name('registrador.')->group(function () {

    Route::get('/dashboard', [RegistradorDashboard::class, 'index'])
        ->name('dashboard');
    /* CRUD personas */
    Route::get('/personas',[PersonaController::class, 'index'])->name('personas.index');
    Route::post('/personas',[PersonaController::class, 'store'])->name('personas.store');
    Route::put('/personas/{id}', [PersonaController::class, 'update'])
        ->name('personas.update');
    Route::delete('/personas/{id}', [PersonaController::class, 'destroy'])
        ->name('personas.destroy');
    /* CRUD personas */
    Route::get('/nacimiento', [NacimientoController::class, 'index'])->name('nacimiento.index');
    Route::post('/nacimiento',[NacimientoController::class, 'store'])->name('nacimiento.store');
    Route::put('/nacimiento/{id}',[NacimientoController::class, 'update'])->name('nacimiento.update');
    Route::delete('/nacimiento/{id}',[NacimientoController::class, 'destroy'])->name('nacimiento.destroy');
    Route::get('/buscar-persona', [PersonaController::class, 'buscarPersona'])->name('buscar-persona');
});

