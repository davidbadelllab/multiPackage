<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::resource('users', UserController::class);

    // Roles
    Route::get('roles/{role}/permissions', [RoleController::class, 'permissions'])
        ->name('roles.permissions');
    Route::post('roles/{role}/permissions', [RoleController::class, 'updatePermissions'])
        ->name('roles.permissions.update');
    Route::resource('roles', RoleController::class);

    // Companies
    Route::get('/companies/{company}/dashboard', [CompanyController::class, 'dashboard'])
        ->name('companies.dashboard');

    Route::resource('companies', CompanyController::class);

    // Branches
    Route::prefix('companies/{company}')->group(function () {
        Route::get('branches/{branch}/dashboard', [BranchController::class, 'dashboard'])
            ->name('companies.branches.dashboard');
        
        Route::get('branches/{branch}/packages', [BranchController::class, 'packages'])
            ->name('companies.branches.packages');

        Route::post('branches/{branch}/packages/{package}/assign-delivery', [BranchController::class, 'assignDelivery'])
            ->name('companies.branches.packages.assign-delivery');

        Route::resource('branches', BranchController::class)
            ->names('companies.branches');
    });

    // Deliveries
    Route::prefix('companies/{company}')->group(function () {
        Route::get('deliveries/{delivery}/dashboard', [DeliveryController::class, 'dashboard'])
            ->name('companies.deliveries.dashboard');

        Route::get('deliveries/{delivery}/packages', [DeliveryController::class, 'packages'])
            ->name('companies.deliveries.packages');

        Route::post('deliveries/{delivery}/location', [DeliveryController::class, 'updateLocation'])
            ->name('companies.deliveries.update-location');

        Route::post('deliveries/{delivery}/packages/{package}/delivered', [DeliveryController::class, 'markPackageAsDelivered'])
            ->name('companies.deliveries.packages.delivered');

        Route::post('deliveries/{delivery}/packages/{package}/failed', [DeliveryController::class, 'markPackageAsFailed'])
            ->name('companies.deliveries.packages.failed');

        Route::resource('deliveries', DeliveryController::class)
            ->names('companies.deliveries');
    });


    // Packages
    Route::prefix('companies/{company}/branches/{branch}')->group(function () {
        Route::post('packages/{package}/return', [PackageController::class, 'markAsReturned'])
            ->name('companies.branches.packages.return');

        Route::resource('packages', PackageController::class)
            ->names('companies.branches.packages');
    });

    // Global Packages (not nested under company/branch)
    Route::resource('packages', PackageController::class);

    // Notifications
    Route::get('/companies/{company}/notifications', function () {
        return Inertia::render('Notifications/Index');
    })->name('companies.notifications');
});

// Public tracking
Route::get('/track', function () {
    return Inertia::render('Packages/Track');
})->name('track');

Route::post('/track', [PackageController::class, 'track'])
    ->name('track.show');

// Include additional route files
require __DIR__.'/auth.php';
require __DIR__.'/notifications.php';
require __DIR__.'/settings.php';
