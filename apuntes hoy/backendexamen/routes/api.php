<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CocheController;
use App\Http\Controllers\RevisionController;


// RUTAS DE CLIENTES

Route::get('/clientes', [ClienteController::class, 'index']);
Route::post('/clientes', [ClienteController::class, 'store']);
Route::get('/clientes/{id}', [ClienteController::class, 'show']);
Route::put('/clientes/{id}', [ClienteController::class, 'update']);
Route::delete('/clientes/{id}', [ClienteController::class, 'destroy']);


// RUTAS DE COCHES

Route::get('/coches', [CocheController::class, 'index']);
Route::post('/coches', [CocheController::class, 'store']);
Route::get('/coches/{id}', [CocheController::class, 'show']);
Route::put('/coches/{id}', [CocheController::class, 'update']);
Route::delete('/coches/{id}', [CocheController::class, 'destroy']);


// RUTAS DE REVISIONES

Route::get('/revisiones', [RevisionController::class, 'index']);
Route::post('/revisiones', [RevisionController::class, 'store']);
Route::get('/revisiones/{id}', [RevisionController::class, 'show']);
Route::put('/revisiones/{id}', [RevisionController::class, 'update']);
Route::delete('/revisiones/{id}', [RevisionController::class, 'destroy']);


// CONSULTAS ADICIONALES

Route::get('/clientes/{id}/coches', [ClienteController::class, 'coches']);

Route::get('/coches-revisiones', [CocheController::class, 'cochesRevisiones']);

Route::get('/coches/{id}/revisiones', [CocheController::class, 'revisiones']);



