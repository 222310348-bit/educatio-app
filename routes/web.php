<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\ClasesController;
use App\Http\Controllers\AsistenciasController;
use App\Http\Controllers\Usuario_ClaseController;
use App\Http\Controllers\ConversacionesController;
use App\Http\Controllers\MensajesController;

// Ruta para iniciar sesión
Route::get('/login', function () {
    return view('Login');}
);

// Rutas para Usuarios
Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios.index');
Route::get('/usuarios/create', [UsuariosController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios/store', [UsuariosController::class, 'store'])->name('usuarios.store');

Route::get('/usuarios/edit/{IdUsuario_PK}', [UsuariosController::class, 'edit'])->where('IdUsuario_PK', '[0-9]+');
Route::put('/usuarios/edit/{IdUsuario_PK}', [UsuariosController::class, 'update'])->where('IdUsuario_PK', '[0-9]+');

Route::get('/usuarios/show/{IdUsuario_PK}', [UsuariosController::class, 'show'])->where('IdUsuario_PK', '[0-9]+');
Route::delete('/usuarios/destroy/{IdUsuario_PK}', [UsuariosController::class, 'destroy'])->where('IdUsuario_PK', '[0-9]+');



//Rutas para Roles
Route::get('/roles', [RolesController::class, 'index'])->name('roles.index');

// Rutas para Clases
Route::get('/clases', [ClasesController::class, 'index'])->name('clases.index');

// Rutas para Asistencias
Route::get('/asistencias', [AsistenciasController::class, 'index'])->name('asistencias.index');

// Rutas para Usuario_Clase
Route::get('/usuario_clase', [Usuario_ClaseController::class, 'index'])->name('usuario_clase.index');

// Rutas para Conversaciones
Route::get('/conversaciones', [ConversacionesController::class, 'index'])->name('conversaciones.index');

// Rutas para Mensajes
Route::get('/mensajes', [MensajesController::class, 'index'])->name('mensajes.index');