<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BairroController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [BairroController::class, 'topBairros']);
