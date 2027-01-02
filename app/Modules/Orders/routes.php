<?php

use App\Modules\Orders\Http\Controllers\AdminOrderController;
use App\Modules\Orders\Http\Controllers\CheckoutController;
use App\Modules\Orders\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Orders team - Checkout & Orders

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // order detail page, owner only (Must 1)
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // customer cancels a pending order (Must 2)
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// admin order list with a status dropdown (Must 3), admins only
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    // TODO (Orders team, Stretch): admin order detail page
    // Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
});
