<?php

use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/karya', [HomeController::class, 'filterKarya'])->name('api.karya');
Route::get('/karya/{id}', [DashboardController::class, 'showKarya'])->name('karya.show');

Route::post('/midtrans/notification', [MidtransController::class, 'notification'])->name('midtrans.notification');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/checkout/{id}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{id}', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('client.pesanan');
    Route::get('/pesanan/{invoice_number}', [OrderController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{invoice_number}/cek-status', [OrderController::class, 'checkStatus'])->name('pesanan.check-status');
    Route::post('/pesanan/{invoice_number}/retry-snap', [OrderController::class, 'retrySnap'])->name('pesanan.retry-snap');
    Route::get('/pesanan/{invoice_number}/unduh/{detail_id}', [OrderController::class, 'downloadDigital'])->name('pesanan.download');
});

Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'adminDashboard'])->name('dashboard');
    Route::resource('etalase', AdminProdukController::class)
        ->parameters(['etalase' => 'produk'])
        ->except(['show']);
});
