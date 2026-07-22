<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// cuando esten en la raiz de la web, se va ejecutar la funcioin index del controlador ProductController

Route::get('/', [ProductController::class, 'index']);
Route::get('/catalogo', [ProductController::class, 'index'])->name('catalogo');
