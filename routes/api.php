<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;


Route::post('/login', [ApiController::class, 'login']);


Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [ApiController::class, 'logout']);
    Route::get('/participantes', [ApiController::class, 'listarParticipantes']);
    Route::get('/premios', [ApiController::class, 'listarPremios']);
    Route::post('/participantes', [ApiController::class, 'registrarParticipante']);
    Route::post('/participantes/{id}', [ApiController::class, 'actualizarParticipante']);
    Route::delete('/participantes/{id}', [ApiController::class, 'eliminarParticipante']);
});