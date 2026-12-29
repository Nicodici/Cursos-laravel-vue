<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;

//Limpiamos la ruta principal, creando un DashboardController, y delegando la lógica de renderizado a su método index.

//Lista de rutas publicas
Route::get('/', [DashboardController::class, 'index'])->name('home');


//Lista de rutas que necesitan autenticación y verificación de usuario
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [UserController::class, 'index'])->middleware('can:view user')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('can:edit user')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('can:update user')->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('can:delete user')->name('users.destroy');
    Route::resource('/roles', RoleController::class);
    Route::resource('/categories', CategoryController::class);
    Route::resource('/courses', CourseController::class);
});

// Rutas internas adicionales para manejar roles y cursos pueden ser agregadas aquí. Para los usuarios externos se debera gestionar en api.php
