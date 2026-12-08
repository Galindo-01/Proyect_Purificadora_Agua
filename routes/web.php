<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PagosController;

Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::post('/cotizacion', [LandingController::class, 'enviarCotizacion'])
    ->middleware('throttle:5,1')
    ->name('landing.cotizacion');

Route::middleware('auth')->group(function () {
    Route::resource('equipos', EquipoController::class);

    Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::get('/pedidos/create', [PedidoController::class, 'create'])->name('pedidos.create');
    Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
    Route::get('/pedidos/{id}', [PedidoController::class, 'show'])->name('pedidos.show');
    Route::put('/pedidos/{id}/estado', [PedidoController::class, 'cambiarEstado'])->name('pedidos.estado');

    Route::get('/paquetes', [PaqueteController::class, 'index'])->name('paquetes.index');
    Route::get('/paquetes/create', [PaqueteController::class, 'create'])->name('paquetes.create');
    Route::post('/paquetes', [PaqueteController::class, 'store'])->name('paquetes.store');
    Route::get('/paquetes/{paquete}', [PaqueteController::class, 'show'])->name('paquetes.show');
    Route::get('/paquetes/{paquete}/edit', [PaqueteController::class, 'edit'])->name('paquetes.edit');
    Route::put('/paquetes/{paquete}', [PaqueteController::class, 'update'])->name('paquetes.update');
    Route::delete('/paquetes/{paquete}', [PaqueteController::class, 'destroy'])->name('paquetes.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');

    Route::middleware(function ($request, $next) {
        if ($request->user()?->email === 'empleado@dagal.com') {
            abort(403, 'Acceso restringido: el perfil de empleado no tiene permiso para el módulo de pagos.');
        }

        return $next($request);
    })->group(function () {
        Route::get('/pagos', [PagosController::class, 'index'])->name('pagos.index');
        Route::get('/pagos/estado', [PagosController::class, 'estado'])->name('pagos.estado');
        Route::get('/pagos/create', [PagosController::class, 'create'])->name('pagos.create');
        Route::post('/pagos', [PagosController::class, 'store'])->name('pagos.store');
        Route::get('/pagos/{pago}/edit', [PagosController::class, 'edit'])->name('pagos.edit');
        Route::put('/pagos/{pago}', [PagosController::class, 'update'])->name('pagos.update');
        Route::delete('/pagos/{pago}', [PagosController::class, 'destroy'])->name('pagos.destroy');
    });
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
require __DIR__ . '/auth.php';