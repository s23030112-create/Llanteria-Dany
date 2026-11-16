<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\UserRoleController;
use Illuminate\Support\Facades\Route;

// 1. Ruta pública (iniciar sesión y obtener token)
Route::post('/login', [AuthController::class, 'login']);

// 2. Rutas privadas (requieren Bearer Token + permisos de Spatie)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('productos', ProductoController::class);
    Route::post('/usuarios/{user}/asignar-rol', [UserRoleController::class, 'assignRole']);
});
