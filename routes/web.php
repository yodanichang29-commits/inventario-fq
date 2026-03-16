<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\PapelController;
use App\Http\Controllers\ClienteController;


Route::get('/',                [InventarioController::class, 'index'])->name('inv.index');
Route::get('/inventario',      [InventarioController::class, 'index'])->name('inv.index');

Route::post('/inventario/mov', [InventarioController::class, 'movimiento'])->name('inv.mov');
Route::post('/inventario/producto/guardar', [InventarioController::class, 'guardarProducto'])->name('inv.producto.guardar');
Route::post('/inventario/producto/eliminar', [InventarioController::class, 'eliminarProducto'])->name('inv.producto.eliminar');

Route::get('/inventario/movimientos', [InventarioController::class, 'movimientos'])->name('inv.movimientos');
Route::get('/inventario/bajo-stock',  [InventarioController::class, 'bajo'])->name('inv.bajo');

Route::get('/inventario/buscar', [InventarioController::class, 'buscar'])
     ->name('inv.buscar');
Route::get('/inventario/movimientos/buscar', [InventarioController::class, 'movimientosBuscar'])->name('inv.mov.buscar');
Route::get('/inventario/bajo-stock/buscar',  [InventarioController::class, 'bajoBuscar'])->name('inv.bajo.buscar');


// Rutas para inventario de PAPEL
Route::prefix('papel')->group(function () {
    Route::get('/',                    [PapelController::class, 'index'])->name('papel.index');
    Route::post('/mov',                [PapelController::class, 'movimiento'])->name('papel.mov');
    Route::post('/producto/guardar',   [PapelController::class, 'guardarProducto'])->name('papel.producto.guardar');
    Route::get('/movimientos',         [PapelController::class, 'movimientos'])->name('papel.movimientos');
    Route::get('/bajo-stock',          [PapelController::class, 'bajo'])->name('papel.bajo');
    Route::get('/buscar',              [PapelController::class, 'buscar'])->name('papel.buscar');
    Route::get('/movimientos/buscar',  [PapelController::class, 'movimientosBuscar'])->name('papel.mov.buscar');
    Route::get('/bajo-stock/buscar',   [PapelController::class, 'bajoBuscar'])->name('papel.bajo.buscar');
});

// Rutas para CLIENTES (simplificadas)
Route::get('/clientes',                  [ClienteController::class, 'index'])->name('clientes.index');
Route::get('/clientes/buscar',           [ClienteController::class, 'buscar'])->name('clientes.buscar');
Route::post('/clientes/guardar',         [ClienteController::class, 'guardar'])->name('clientes.guardar');
Route::post('/clientes/{id}/desactivar', [ClienteController::class, 'desactivar'])->name('clientes.desactivar');