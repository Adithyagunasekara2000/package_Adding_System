<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\UsageController;
use App\Http\Controllers\PackageExtensionController;


Route::get('/', function () {
    return view('dashboard');
});

Route::get('/login', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.index')
            : redirect()->route('user.dashboard');
    }

    return redirect()->route('login');
});

require __DIR__.'/auth.php';



Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard
    Route::get('/dashboard', [PackageController::class, 'index'])->name('user.dashboard');

    // Purchases & Packages
    Route::post('/purchase/{packageId}', [PurchaseController::class, 'store'])->name('purchase.store');
    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('/my-packages', [PurchaseController::class, 'myPackages'])->name('my-packages');
    Route::get('/my-purchases', [PackageController::class, 'myPurchases'])->name('my.purchases');

    // Usage Tracking
    Route::post('/track/pdf/{subcategory}', [UsageController::class, 'trackPdf'])->name('track.pdf');
    Route::post('/track/video/{subcategory}', [UsageController::class, 'trackVideo'])->name('track.video');
    Route::post('/track-usage/{subcategory}', [UsageController::class, 'trackUsage'])->name('track.usage');

    // Package Extensions (User)
    Route::get('/extensions/create/{packageId}', [PackageExtensionController::class, 'create'])->name('extensions.create');
    Route::post('/extensions/store', [PackageExtensionController::class, 'store'])->name('extensions.store');
});


Route::middleware(['auth','admin'])->group(function () {

    // Admin Dashboard / Packages
    Route::get('/packages', [PackageController::class, 'index'])->name('admin.index');

    // User Management
    Route::get('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');

    // Package CRUD
    Route::get('/packages/create', [PackageController::class, 'create'])->name('packages.create');
    Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
    Route::get('/packages/{package}/edit', [PackageController::class, 'edit'])->name('packages.edit');
    Route::put('/packages/{package}', [PackageController::class, 'update'])->name('packages.update');
    Route::delete('/packages/{package}', [PackageController::class, 'destroy'])->name('packages.destroy');

    // Package Extensions (Admin)
    Route::get('/admin/extensions', [PackageExtensionController::class, 'adminIndex'])->name('admin.extensions.index');
    Route::post('/admin/extensions/{id}/approve', [PackageExtensionController::class, 'approve'])->name('extensions.approve');
    Route::post('/admin/extensions/{id}/reject', [PackageExtensionController::class, 'reject'])->name('extensions.reject');
});

