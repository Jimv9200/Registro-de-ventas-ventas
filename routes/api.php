<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VentaController;

Route::prefix('v1')->group(function () {

// 1. Rutas para el CRUD de Clientes (Magia de Laravel)
// apiResource crea automáticamente las rutas GET, POST, PUT y DELETE
Route::apiResource('clientes', ClienteController::class);

// 2. Ruta exclusiva para registrar la Venta
Route::post('ventas', [VentaController::class, 'store']);
});