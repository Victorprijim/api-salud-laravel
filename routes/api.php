<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\PacienteController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('token')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/paciente/historial', [PacienteController::class, 'historial']);
    Route::put('/paciente/biometria', [PacienteController::class, 'biometria']);
    Route::patch('/paciente/biometria', [PacienteController::class, 'biometria']);

    Route::middleware('rol:medico')->group(function () {
        Route::get('/medico/pacientes/{id}', [MedicoController::class, 'show']);
        Route::post('/medico/pacientes/{id}/historial', [MedicoController::class, 'storeHistorial']);
        Route::put('/medico/pacientes/{id}/alergias', [MedicoController::class, 'alergias']);
    });
});
