<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\CitaController; 
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ServicioController;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    
    // Ruta para cerrar sesión
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('dashboard', [DashboardController::class, 'index']);
    Route::apiResource('citas', CitaController::class);
    Route::apiResource('clientes', ClienteController::class);
    Route::apiResource('servicios', ServicioController::class);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

});