<?php

use App\Http\Controllers\ServicioController;
use App\Http\Controllers\AutorizacionController;

Route::get('/', [ServicioController::class, 'index']);
Route::resource('servicios', ServicioController::class);
Route::resource('autorizaciones', AutorizacionController::class);
Route::redirect('/autorizacion', '/autorizaciones');
