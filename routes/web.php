<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\DispatchController;


// 🔥 DESPACHOS (LIMPIO)
Route::get('/crear-despacho', [DispatchController::class, 'create']);
Route::post('/guardar-despacho', [DispatchController::class, 'store']);

Route::get('/despachos', [DispatchController::class, 'index']); // si ya hiciste listado

Route::get('/pedidos/{id}/productos', [PedidoController::class, 'listarProductos']);
Route::get('/clientes', [ClienteController::class, 'index']);

// 🔥 PEDIDOS
Route::resource('pedidos', PedidoController::class);


// 🔥 CLIENTES
Route::resource('clientes', ClienteController::class);


// 🔥 PRODUCTOS
Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/create', [ProductoController::class, 'create']);
Route::post('/productos', [ProductoController::class, 'store']);
Route::get('/productos/{id}/edit', [ProductoController::class, 'edit']);
Route::put('/productos/{id}', [ProductoController::class, 'update']);
Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

// 🔥 DESPACHO
Route::delete('/despachos/{id}', [DispatchController::class, 'destroy']);
Route::get('/despachos/{id}', [DispatchController::class, 'show']);
Route::post('/despachos/{id}/entregar', [DispatchController::class, 'entregar']);

Route::get('/api-clientes', function () {
    return \App\Models\Cliente::all();
});



// 🔥 HOME
Route::get('/', function () {
    return redirect('/productos');



    
});