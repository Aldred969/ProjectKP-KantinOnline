<?php

use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\Pembeli\DashboardController as PembeliDashboardController;
use App\Http\Controllers\Pembeli\OrderController as PembeliOrderController;
use App\Http\Controllers\Pembeli\RatingController as PembeliRatingController;
use App\Http\Controllers\Penjual\BoothController as PenjualBoothController;
use App\Http\Controllers\Penjual\DashboardController as PenjualDashboardController;
use App\Http\Controllers\Penjual\OfflineSaleController as PenjualOfflineSaleController;
use App\Http\Controllers\Penjual\OrderController as PenjualOrderController;
use App\Http\Controllers\Penjual\ProductController as PenjualProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. Route Publik (Dapat Diakses Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/booths', [HomeController::class, 'booths'])->name('booths.index');
Route::get('/booths/{slug}', [HomeController::class, 'showBooth'])->name('booths.show');
Route::get('/products/{slug}', [HomeController::class, 'showProduct'])->name('products.show');
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '(products|booths|qris|payment-proofs)/[A-Za-z0-9._-]+')
    ->name('media.show');

/*
|--------------------------------------------------------------------------
| 2. Route Autentikasi (1 Template Login Terpadu & Registrasi Pembeli)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| 3. Route Khusus Penjual UMKM (Role: penjual)
|--------------------------------------------------------------------------
*/
Route::prefix('penjual')
    ->name('penjual.')
    ->middleware(['auth', 'role:penjual'])
    ->group(function () {
        Route::get('/dashboard', [PenjualDashboardController::class, 'index'])->name('dashboard');

        // Pengelolaan Profil Booth Milik Penjual
        Route::get('/booth', [PenjualBoothController::class, 'edit'])->name('booth.edit');
        Route::put('/booth', [PenjualBoothController::class, 'update'])->name('booth.update');

        // CRUD Produk Milik Penjual
        Route::get('/products', [PenjualProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [PenjualProductController::class, 'create'])->name('products.create');
        Route::post('/products', [PenjualProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [PenjualProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [PenjualProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [PenjualProductController::class, 'destroy'])->name('products.destroy');

        // Pengelolaan Pesanan Masuk Online (Pesanan -> Diproses -> Siap)
        Route::get('/orders', [PenjualOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [PenjualOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [PenjualOrderController::class, 'updateStatus'])->name('orders.update-status');

        // Pencatatan Penjualan Offline Manual (Terpisah dari Pesanan Online Web)
        Route::get('/offline-sales', [PenjualOfflineSaleController::class, 'index'])->name('offline-sales.index');
        Route::post('/offline-sales', [PenjualOfflineSaleController::class, 'store'])->name('offline-sales.store');
        Route::delete('/offline-sales/{offlineSale}', [PenjualOfflineSaleController::class, 'destroy'])->name('offline-sales.destroy');
    });

/*
|--------------------------------------------------------------------------
| 4. Route Khusus Pembeli (Role: pembeli)
|--------------------------------------------------------------------------
*/
Route::prefix('pembeli')
    ->name('pembeli.')
    ->middleware(['auth', 'role:pembeli'])
    ->group(function () {
        Route::get('/dashboard', [PembeliDashboardController::class, 'index'])->name('dashboard');

        // Ringkasan Pemesanan (Checkout), Simpan Pesanan, & Riwayat Pesanan Saya
        Route::post('/orders/preview', [PembeliOrderController::class, 'preview'])->name('orders.preview');
        Route::get('/orders/preview', [PembeliOrderController::class, 'showPreview'])->name('orders.preview.show');
        Route::post('/orders', [PembeliOrderController::class, 'store'])->name('orders.store');
        Route::get('/orders', [PembeliOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [PembeliOrderController::class, 'show'])->name('orders.show');

        // Pemberian Rating & Ulasan Produk (Hanya jika pesanan berstatus Siap)
        Route::post('/orders/{order}/products/{product}/rating', [PembeliRatingController::class, 'store'])
            ->withTrashed()
            ->name('ratings.store');
    });

/*
|--------------------------------------------------------------------------
| 5. Route Khusus Kepala Koperasi UMKM (Role: admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [MonitoringController::class, 'index'])->name('dashboard');
        Route::get('/booths/{booth}', [MonitoringController::class, 'showBooth'])->name('booths.show');

        // Pembuatan Akun Login Penjual & Outlet Baru oleh Kepala Koperasi UMKM
        Route::get('/sellers/create', [MonitoringController::class, 'createSeller'])->name('sellers.create');
        Route::post('/sellers', [MonitoringController::class, 'storeSeller'])->name('sellers.store');
    });
