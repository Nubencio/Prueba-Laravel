<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;


Route::get('/', [WebController::class, 'showLogin'])->name('login');
Route::post('/login', [WebController::class, 'login'])->name('login.post');


Route::middleware('auth')->group(function () {
    Route::post('/logout', [WebController::class, 'logout'])->name('logout');
    Route::get('/panel', [WebController::class, 'panel'])->name('panel');
    Route::get('/rifa', [WebController::class, 'rifa'])->name('rifa');
    Route::post('/rifa', [WebController::class, 'accionRifa'])->name('rifa.accion');
    Route::get('/buscar', [WebController::class, 'buscar'])->name('buscar');
    Route::get('/subir', [WebController::class, 'subirForm'])->name('subir');
    Route::post('/subir', [WebController::class, 'subirArchivo'])->name('subir.post');
    Route::get('/archivos', [WebController::class, 'archivos'])->name('archivos');
});