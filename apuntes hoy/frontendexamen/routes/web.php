<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CocheController;
use App\Http\Controllers\RevisionController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// CLIENTES
Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');

Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
Route::get('/clientes/crear', [ClienteController::class, 'create'])->name('clientes.create');
Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
Route::get('/clientes/{id}/editar', [ClienteController::class, 'edit'])->name('clientes.edit');
Route::put('/clientes/{id}', [ClienteController::class, 'update'])->name('clientes.update');
Route::delete('/clientes/{id}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

// coches
Route::get('/coches', [CocheController::class, 'index'])->name('coches.index');
Route::get('/coches/crear', [CocheController::class, 'create'])->name('coches.create');
Route::post('/coches', [CocheController::class, 'store'])->name('coches.store');
Route::get('/coches/{id}/editar', [CocheController::class, 'edit'])->name('coches.edit');
Route::put('/coches/{id}', [CocheController::class, 'update'])->name('coches.update');
Route::delete('/coches/{id}', [CocheController::class, 'destroy'])->name('coches.destroy');

// REVISIONES
Route::get('/revisiones', [RevisionController::class, 'index'])->name('revisiones.index');
Route::get('/revisiones/crear', [RevisionController::class, 'create'])->name('revisiones.create');
Route::post('/revisiones', [RevisionController::class, 'store'])->name('revisiones.store');
Route::get('/revisiones/{id}/editar', [RevisionController::class, 'edit'])->name('revisiones.edit');
Route::put('/revisiones/{id}', [RevisionController::class, 'update'])->name('revisiones.update');
Route::delete('/revisiones/{id}', [RevisionController::class, 'destroy'])->name('revisiones.destroy');
