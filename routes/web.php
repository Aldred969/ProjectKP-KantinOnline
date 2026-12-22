<?php

use App\Http\Controllers\Admin\BoothController as AdminBoothController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Pembeli\CartController as PembeliCartController;
use App\Http\Controllers\Pembeli\DashboardController as PembeliDashboardController;
use App\Http\Controllers\Pembeli\OrderController as PembeliOrderController;
use App\Http\Controllers\Pembeli\ProfileController as PembeliProfileController;
use App\Http\Controllers\Pembeli\RatingController as PembeliRatingController;
use App\Http\Controllers\Penjual\AccountController as PenjualAccountController;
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
Route::get('/search', [HomeController::class, 'search'])->name('products.search');
Route::get('/kategori/{slug}', [HomeController::class, 'searchByCategory'])->name('categories.show');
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

    // Lupa Password & Reset Password (Khusus Akun Pembeli)
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Notifikasi Pesanan Interaktif (Polling & Tandai Dibaca untuk Pembeli dan Penjual)
Route::middleware('auth')->group(function () {
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])->name('notifications.poll');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
});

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

        // User Control Akun Penjual (Pengaturan Email Login & Ubah Kata Sandi)
        Route::get('/account', [PenjualAccountController::class, 'edit'])->name('account.edit');
        Route::put('/account/email', [PenjualAccountController::class, 'updateEmail'])->name('account.email');
        Route::put('/account/password', [PenjualAccountController::class, 'updatePassword'])->name('account.password');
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

        // Profil Akun Pembeli & Ubah Kata Sandi
        Route::get('/profile', [PembeliProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [PembeliProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [PembeliProfileController::class, 'updatePassword'])->name('profile.password');

        // Keranjang Belanja (Pilah Produk Sebelum Checkout Pembayaran)
        Route::get('/cart', [PembeliCartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add', [PembeliCartController::class, 'add'])->name('cart.add');
        Route::patch('/cart/{cartItem}', [PembeliCartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/{cartItem}', [PembeliCartController::class, 'destroy'])->name('cart.destroy');
        Route::post('/cart/checkout', [PembeliCartController::class, 'checkout'])->name('cart.checkout');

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
        Route::get('/reports/print', [MonitoringController::class, 'printReport'])->name('reports.print');
        Route::get('/booths/{booth}', [MonitoringController::class, 'showBooth'])->name('booths.show');
        Route::get('/booths/{booth}/print', [MonitoringController::class, 'printBooth'])->name('booths.print');

        // Pengaturan / Edit Profil Warung oleh Kepala Koperasi UMKM (Admin)
        Route::get('/booths/{booth}/edit', [AdminBoothController::class, 'edit'])->name('booths.edit');
        Route::put('/booths/{booth}', [AdminBoothController::class, 'update'])->name('booths.update');

        // Manajemen & Pembuatan Akun Pengguna (Pembeli, Penjual, Admin) serta Reset Password User oleh Admin
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/password', [AdminUserController::class, 'editPassword'])->name('users.password.edit');
        Route::put('/users/{user}/password', [AdminUserController::class, 'updatePassword'])->name('users.password.update');

        // Pembuatan Akun Login Penjual & Outlet Baru oleh Kepala Koperasi UMKM
        Route::get('/sellers/create', [MonitoringController::class, 'createSeller'])->name('sellers.create');
        Route::post('/sellers', [MonitoringController::class, 'storeSeller'])->name('sellers.store');

        // Pengaturan Profil & Keamanan Akun Kepala Koperasi UMKM (Admin)
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    });
