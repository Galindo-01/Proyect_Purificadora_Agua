<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('landing-page.landing');
})->name('landing.index'); */

Route::get('/', [LandingController::class, 'index'])->name('landing.index');

Route::post('/cotizacion', [LandingController::class, 'enviarCotizacion'])->name('landing.cotizacion');

