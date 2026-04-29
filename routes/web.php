<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ArtistaController;

// ─── AUTH ────────────────────────────────────────────────────────────────────
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout',   [AuthController::class, 'logout']);
Route::get('/api/me',    [AuthController::class, 'me']);

// ─── PRODUCTOS (públicas) ────────────────────────────────────────────────────
Route::get('/api/productos',      [ProductoController::class, 'index']);
Route::get('/api/productos/{id}', [ProductoController::class, 'show']);

// ─── PRODUCTOS (admin) ───────────────────────────────────────────────────────
Route::post('/api/admin/productos',         [ProductoController::class, 'store']);
Route::put('/api/admin/productos/{id}',     [ProductoController::class, 'update']);
Route::delete('/api/admin/productos/{id}',  [ProductoController::class, 'destroy']);

// ─── ARTISTAS (públicas) ─────────────────────────────────────────────────────
Route::get('/api/artistas',      [ArtistaController::class, 'index']);
Route::get('/api/artistas/{id}', [ArtistaController::class, 'show']);

// ─── PEDIDOS ─────────────────────────────────────────────────────────────────
Route::post('/api/pedidos',                        [PedidoController::class, 'store']);        // Checkout
Route::get('/api/mis-pedidos',                     [PedidoController::class, 'misPedidos']);   // Usuario auth
Route::get('/api/admin/pedidos',                   [PedidoController::class, 'index']);        // Admin
Route::get('/api/admin/pedidos/{id}',              [PedidoController::class, 'show']);         // Admin detalle
Route::put('/api/admin/pedidos/{id}/estado',       [PedidoController::class, 'updateEstado']); // Admin cambio estado

// ─── USUARIOS (admin) ────────────────────────────────────────────────────────
Route::get('/api/admin/users',        [AdminController::class, 'getUsers']);
Route::get('/api/admin/users/{id}',   [AdminController::class, 'getUser']);
Route::put('/api/admin/users/{id}',   [AdminController::class, 'updateUser']);
Route::delete('/api/admin/users/{id}',[AdminController::class, 'destroyUser']);

// ─── Catch-all → Vue Router SPA ──────────────────────────────────────────────
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
