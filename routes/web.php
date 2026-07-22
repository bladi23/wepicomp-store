<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// cuando esten en la raiz de la web, se va ejecutar la funcioin index del controlador ProductController

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/catalogo', [ProductController::class, 'index'])->name('catalogo');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
