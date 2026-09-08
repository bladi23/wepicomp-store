<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OrderAdminController;
use App\Http\Controllers\OrderMessageController;
use App\Http\Controllers\PcBuilderController;
use App\Http\Controllers\ProductAdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WarrantyController;
use Illuminate\Support\Facades\Route;

// cuando esten en la raiz de la web, se va ejecutar la funcioin index del controlador ProductController

Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/catalogo', [ProductController::class, 'index'])->name('catalogo');
Route::get('/producto/{product}', [ProductController::class, 'show'])->name('catalogo.show');
Route::get('/arma-tu-pc', [PcBuilderController::class, 'index'])->name('pc-builder.index');
Route::post('/arma-tu-pc/seleccionar/{product}', [PcBuilderController::class, 'select'])->name('pc-builder.select');
Route::delete('/arma-tu-pc/seleccion/{step}', [PcBuilderController::class, 'remove'])->name('pc-builder.remove');
Route::delete('/arma-tu-pc', [PcBuilderController::class, 'clear'])->name('pc-builder.clear');
Route::post('/arma-tu-pc/carrito', [PcBuilderController::class, 'addToCart'])->name('pc-builder.cart');
Route::post('/arma-tu-pc/refrigeracion-incluida', [PcBuilderController::class, 'skipCooling'])->name('pc-builder.cooling.skip');
Route::patch('/arma-tu-pc/cantidad/{step}', [PcBuilderController::class, 'updateQuantity'])->name('pc-builder.quantity');
Route::get('/garantias', [WarrantyController::class, 'show'])->name('warranty.show');
Route::get('/garantias/documento', [WarrantyController::class, 'document'])->name('warranty.document');
Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/carrito/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrito/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/carrito', [CartController::class, 'clear'])->name('cart.clear');

Route::middleware(['auth', 'verified', 'active'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('customer')->group(function () {
        Route::get('finalizar-pedido', [CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('finalizar-pedido', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('mis-pedidos', [CustomerOrderController::class, 'index'])->name('customer.orders.index');
        Route::get('mis-pedidos/{order}', [CustomerOrderController::class, 'show'])->name('customer.orders.show');
    });

    Route::middleware('staff')->group(function () {
        Route::get('productos', [ProductAdminController::class, 'index'])->name('products.index');
        Route::get('productos/crear', [ProductAdminController::class, 'create'])->name('products.create');
        Route::post('productos', [ProductAdminController::class, 'store'])->name('products.store');
        Route::get('productos/{product}/editar', [ProductAdminController::class, 'edit'])->name('products.edit');
        Route::put('productos/{product}', [ProductAdminController::class, 'update'])->name('products.update');
        Route::delete('productos/{product}', [ProductAdminController::class, 'destroy'])->name('products.destroy');

        Route::get('categorias', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('categorias', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('categorias/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categorias/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('pedidos', [OrderAdminController::class, 'index'])->name('orders.index');
        Route::get('pedidos/{order}', [OrderAdminController::class, 'show'])->name('orders.show');
        Route::patch('pedidos/{order}/estado', [OrderAdminController::class, 'updateStatus'])->name('orders.status');
        Route::patch('pedidos/{order}/pago', [OrderAdminController::class, 'updatePayment'])->name('orders.payment');
        Route::get('pedidos/{order}/comprobante', [OrderAdminController::class, 'receipt'])->name('orders.receipt');
        Route::post('pedidos/{order}/mensajes', [OrderMessageController::class, 'store'])->name('orders.messages.store');
        Route::get('garantias/administrar', [WarrantyController::class, 'edit'])->name('warranty.admin.edit');
        Route::post('garantias/administrar', [WarrantyController::class, 'update'])->name('warranty.admin.update');
    });

    Route::middleware('admin')->group(function () {
        Route::get('empleados', [EmployeeController::class, 'index'])->name('employees.index');
        Route::post('empleados', [EmployeeController::class, 'store'])->name('employees.store');
        Route::patch('empleados/{employee}/estado', [EmployeeController::class, 'updateStatus'])->name('employees.status');
        Route::post('empleados/{employee}/restablecer-clave', [EmployeeController::class, 'sendPasswordReset'])->name('employees.password-reset');
    });
});

require __DIR__.'/settings.php';
