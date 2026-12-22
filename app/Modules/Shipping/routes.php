<?php

use App\Modules\Shipping\Http\Controllers\AdminShipmentController;
use App\Modules\Shipping\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->get('/orders/{order}/tracking', [TrackingController::class, 'show'])
    ->name('shipping.tracking');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/shipments', [AdminShipmentController::class, 'index'])->name('shipments.index');
    Route::patch('/shipments/{shipment}/ship', [AdminShipmentController::class, 'ship'])->name('shipments.ship');
    Route::patch('/shipments/{shipment}/deliver', [AdminShipmentController::class, 'deliver'])->name('shipments.deliver');
});
