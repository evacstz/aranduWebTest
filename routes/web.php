<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BairroController;
use App\Http\Controllers\IncidenciaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [BairroController::class, 'topBairros']);
Route::get('/incidencias', [IncidenciaController::class, 'Incidencias']);
