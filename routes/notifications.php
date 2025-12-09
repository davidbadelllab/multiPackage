<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::get('/notifications/settings', [NotificationController::class, 'settings'])
        ->name('notifications.settings');

    Route::put('/notifications/settings', [NotificationController::class, 'updateSettings'])
        ->name('notifications.settings.update');

    Route::post('/notifications/mark-as-read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.mark-as-read');

    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.mark-all-as-read');

    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])
        ->name('notifications.destroy');

    Route::delete('/notifications', [NotificationController::class, 'destroyAll'])
        ->name('notifications.destroy-all');

    // Company specific notifications
    Route::get('/companies/{company}/notifications', [NotificationController::class, 'companyNotifications'])
        ->name('companies.notifications');
});
