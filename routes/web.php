<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\ProfesorController;

// Redirigir la raíz '/' a la lista de aulas
Route::get('/', [AulaController::class, 'index'])->name('aulas.index');

Route::get('/grafico', [AulaController::class, 'grafico'])->name('aulas.grafico');

// Rutas REST completas para aulas
Route::resource('aulas', AulaController::class);

// Rutas anidadas REST para profesores dentro de cada aula
Route::resource('aulas.profesores', ProfesorController::class)->parameters([
    'profesores' => 'profesor'
]);
