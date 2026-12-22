<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;

//Limpiamos la ruta principal, creando un DashboardController, y delegando la lógica de renderizado a su método index.

//Lista de rutas publicas
Route::get('/', [DashboardController::class, 'index']);


//Lista de rutas que necesitan autenticación y verificación de usuario
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::resource('/roles', RoleController::class);
    Route::resource('/categories', CategoryController::class);
    Route::resource('/courses', CourseController::class);
});

// Rutas internas adicionales para manejar roles y cursos pueden ser agregadas aquí. Para los usuarios externos se debera gestionar en api.php
