<?php

use Illuminate\Support\Facades\Route;
use Vendor\GestionStands\Controllers\PlanoController;
use Vendor\GestionStands\Controllers\ZonaController;
use Vendor\GestionStands\Controllers\ReservaController;
use Vendor\GestionStands\Controllers\ZonesController;

$middleware = config('gestion-stands.middleware', []);

Route::middleware($middleware)->prefix('api')->group(function () {
    // API routes for planos
    Route::apiResource('planos', PlanoController::class);
    Route::put('planos/{plano}/predeterminado', [PlanoController::class, 'setPredeterminado']);

    // API routes for zonas
    Route::apiResource('zonas', ZonaController::class);
    Route::get('zonas/{zona}/reservas', [ZonaController::class, 'getReservas']);

    // API routes for reservas
    Route::post('reservas', [ReservaController::class, 'store']);
    Route::put('reservas/{reserva}/confirmar', [ReservaController::class, 'confirmar']);
    Route::delete('reservas/{reserva}', [ReservaController::class, 'destroy']);
});

// Route for zones page
Route::middleware($middleware)->get('/zones', [ZonesController::class, 'index']);