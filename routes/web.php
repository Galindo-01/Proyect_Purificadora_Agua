<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::post('/cotizacion', [LandingController::class, 'enviarCotizacion'])->name('landing.cotizacion');

Route::middleware('auth')->group(function () {
    Route::resource('equipos', EquipoController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';