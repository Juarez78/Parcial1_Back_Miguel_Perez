<?php

use App\Http\Controllers\Api\MarcaController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProveedorController;
use Illuminate\Support\Facades\Route;


Route::prefix('marcas')->group(function () {
    Route::get('/', [MarcaController::class, 'index']);
    Route::post('/', [MarcaController::class, 'store']);
    Route::put('/{idMarca}', [MarcaController::class, 'update']);
    Route::delete('/{idMarca}', [MarcaController::class, 'destroy']);
});

Route::prefix('categorias')->group(function () {
    Route::get('/', [CategoriaController::class, 'index']);
    Route::post('/', [CategoriaController::class, 'store']);
    Route::put('/{idCategoria}', [CategoriaController::class, 'update']);
    Route::delete('/{idCategoria}', [CategoriaController::class, 'destroy']);
});

Route::prefix('proveedores')->group(function () {
    Route::get('/', [ProveedorController::class, 'index']);
    Route::post('/', [ProveedorController::class, 'store']);
    Route::put('/{idProveedor}', [ProveedorController::class, 'update']);
    Route::delete('/{idProveedor}', [ProveedorController::class, 'destroy']);
});
