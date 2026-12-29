<?php

use App\Http\Controllers\AdminAccountController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminOutletController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminPromoController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Halaman Pelanggan NW Express Laundry)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/outlet', [OutletController::class, 'index'])->name('outlets.index');
Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin', function () {
    return redirect()
        ->route('admin.login')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
});
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    // Orders Management (Bisa diakses super_admin dan admin_outlet)
    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
    Route::put('/pesanan/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::post('/pesanan/{order}/konfirmasi', [AdminOrderController::class, 'confirm'])->name('orders.confirm');
    Route::patch('/pesanan/{order}/timbangan', [AdminOrderController::class, 'updateWeight'])->name('orders.weigh');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/pesanan/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/pesanan/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');

    // Menu Khusus Super Admin (Diblokir untuk admin_outlet)
    Route::middleware('super_admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Outlets CRUD
        Route::resource('outlets', AdminOutletController::class)->except(['show']);

        // Services & Pricing CRUD
        Route::delete('services/{service}/photo', [AdminServiceController::class, 'deletePhoto'])->name('services.delete-photo');
        Route::resource('services', AdminServiceController::class)->except(['show']);

        // Promos CRUD
        Route::resource('promos', AdminPromoController::class)->except(['show']);

        // Business Profile
        Route::get('/profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [AdminProfileController::class, 'update'])->name('profile.update');

        // Account Settings & User Management
        Route::get('/akun', [AdminAccountController::class, 'edit'])->name('account.edit');
        Route::put('/akun', [AdminAccountController::class, 'update'])->name('account.update');
        Route::post('/akun', [AdminAccountController::class, 'store'])->name('account.store');
        Route::put('/akun/{admin}', [AdminAccountController::class, 'updateMember'])->name('account.member.update');
        Route::delete('/akun/{admin}', [AdminAccountController::class, 'destroy'])->name('account.destroy');
    });
});
