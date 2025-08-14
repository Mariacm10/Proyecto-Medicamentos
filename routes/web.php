<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicamentoController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('medicamentos', MedicamentoController::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
