<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsuarioController;

Route::get('/', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);

Route::get('/perfil', [LoginController::class, 'perfil']);

Route::get('/admin/usuarios', [UsuarioController::class, 'index']);
Route::get('/admin/usuarios/create', [UsuarioController::class, 'create']);
Route::post('/admin/usuarios', [UsuarioController::class, 'store']);
Route::get('/admin/usuarios/{id}/edit', [UsuarioController::class, 'edit']);
Route::put('/admin/usuarios/{id}', [UsuarioController::class, 'update']);
Route::delete('/admin/usuarios/{id}', [UsuarioController::class, 'destroy']);