<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController; 
use App\Http\Controllers\AuthController; // ¡Agregamos el controlador de seguridad!
use App\Http\Controllers\PedidoController;




// 1. Rutas Públicas (Cualquiera puede entrar)
Route::post('/login', [AuthController::class, 'login']);
Route::apiResource('productos', ProductoController::class);

// 2. Rutas Privadas (Solo con Token de Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // ¡La nueva ruta extra!
    Route::post('/pedidos', [PedidoController::class, 'store']);
});

});