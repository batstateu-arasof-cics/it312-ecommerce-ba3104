<?php

use App\Modules\Notifications\Http\Controllers\NotificationLogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/notifications', [NotificationLogController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notificationLog}/resend', [NotificationLogController::class, 'resend'])->name('notifications.resend');
});
