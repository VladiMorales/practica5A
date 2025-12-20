<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\PonenteController;
use App\Http\Controllers\AsistenteController;
/* Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api'); */

//Rutas para Eventos
Route::get('/eventos', [EventoController::class, 'index']);
// Recuperar un evento específico
Route::get('/eventos/{id}', [EventoController::class, 'show']);
// Almacenar un evento nuevo
Route::post('/eventos', [EventoController::class, 'store']);
// Actualizar un evento específico
Route::put('/eventos/{evento}', [EventoController::class, 'update']);
// Eliminar un evento específico
Route::delete('/eventos/{id}', [EventoController::class, 'destroy']);

//Rutas para Ponentes
Route::get('/ponentes', [PonenteController::class, 'index']);
// Recuperar un ponente específico
Route::get('/ponentes/{id}', [PonenteController::class, 'show']);
// Almacenar un ponente nuevo
Route::post('/ponentes', [PonenteController::class, 'store']);
// Actualizar un ponente específico
Route::put('/ponentes/{asistente}', [PonenteController::class, 'update']);
// Eliminar un ponente específico
Route::delete('/ponentes/{id}', [PonenteController::class, 'destroy']);

//Rutas para Asistentes
Route::get('/asistentes', [AsistenteController::class, 'index']);
// Recuperar un ponente específico
Route::get('/asistentes/{id}', [AsistenteController::class, 'show']);
// Almacenar un ponente nuevo
Route::post('/asistentes', [AsistenteController::class, 'store']);
// Actualizar un ponente específico
Route::put('/asistentes/{asistente}', [AsistenteController::class, 'update']);
// Eliminar un ponente específico
Route::delete('/asistentes/{id}', [AsistenteController::class, 'destroy']);

