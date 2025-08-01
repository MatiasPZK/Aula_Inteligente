<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\ProfesorController;

// Redirigir la raíz '/' a la lista de aulas
Route::get('/', function () {
    return redirect()->route('aulas.index');
});

// Rutas REST completas para aulas
Route::resource('aulas', AulaController::class);

// Rutas anidadas REST para profesores dentro de cada aula
Route::resource('aulas.profesores', ProfesorController::class)->parameters([
    'profesores' => 'profesor'
]);
