<?php

use Illuminate\Support\Facades\Route;

/* TEST */
Route::get('/test', function () {
    return 'API OK';
});

/* CLIENTES */
Route::get('/clientes', function () {
    return [
        ['id' => 1, 'nombre' => 'Juan'],
        ['id' => 2, 'nombre' => 'Maria']
    ];
});

/* PRODUCTOS */
Route::get('/productos', function () {
    return [
        ['id' => 1, 'nombre' => 'Carne'],
        ['id' => 2, 'nombre' => 'Mariscos']
    ];
});