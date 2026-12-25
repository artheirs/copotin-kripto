<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Seller;
use App\Http\Controllers\StorePageController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/barang', [CatalogController::class, 'index'])->name('catalog');
Route::get('/barang/{product:slug}', [CatalogController::class, 'show'])->name('product.show');
Route::get('/toko/{store:slug}', [StorePageController::class, 'show'])->name('store.show');
Route::view('/ketentuan', 'terms')->name('terms');
Route::view('/bantuan', 'faq')->name('faq');

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Pembeli (semua akun yang login punya peran pembeli)
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/akun/profil', [Buyer\AccountController::class, 'profile'])->name('account.profile');
    Route::put('/akun/profil', [Buyer\AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/akun/kata-sandi', [Buyer\AccountController::class, 'updatePassword'])->name('account.password');
    Route::post('/akun/alamat', [Buyer\AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::put('/akun/alamat/{address}', [Buyer\AccountController::class, 'updateAddress'])->name('addresses.update');
    Route::post('/akun/alamat/{address}/utama', [Buyer\AccountController::class, 'primaryAddress'])->name('addresses.primary');
    Route::delete('/akun/alamat/{address}', [Buyer\AccountController::class, 'destroyAddress'])->name('addresses.destroy');

    Route::get('/wishlist', [Buyer\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product:id}', [Buyer\WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/akun/kendaraan', [Buyer\VehicleController::class, 'index'])->name('vehicles.index');
    Route::post('/akun/kendaraan', [Buyer\VehicleController::class, 'store'])->name('vehicles.store');
    Route::delete('/akun/kendaraan/{vehicle}', [Buyer\VehicleController::class, 'destroy'])->name('vehicles.destroy');

    Route::get('/keranjang', [Buyer\CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [Buyer\CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{cartItem}', [Buyer\CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cartItem}', [Buyer\CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [Buyer\CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [Buyer\CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [Buyer\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:code}', [Buyer\OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order:code}/batal', [Buyer\OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order:code}/diterima', [Buyer\OrderController::class, 'received'])->name('orders.received');
    Route::post('/pesanan/{order:code}/kesesuaian', [Buyer\OrderController::class, 'conformity'])->name('orders.conformity');
    Route::post('/pesanan/{order:code}/ulasan', [Buyer\OrderController::class, 'review'])->name('orders.review');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifikasi/{id}', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::get('/jadi-penjual', [Seller\StartController::class, 'create'])->name('seller.start');
    Route::post('/jadi-penjual', [Seller\StartController::class, 'store'])->name('seller.start.store');
});

// Penjual
Route::middleware(['auth', 'active', 'role:penjual'])->prefix('penjual')->name('seller.')->group(function () {
    Route::get('/', [Seller\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/toko', [Seller\StoreController::class, 'edit'])->name('store.edit');
    Route::put('/toko', [Seller\StoreController::class, 'update'])->name('store.update');
    Route::get('/verifikasi', [Seller\VerificationController::class, 'create'])->name('verification');
    Route::post('/verifikasi', [Seller\VerificationController::class, 'store'])->name('verification.store');
    Route::post('/verifikasi/kode', [Seller\VerificationController::class, 'confirm'])->middleware('throttle:10,1')->name('verification.confirm');

    Route::get('/barang', [Seller\ProductController::class, 'index'])->name('products.index');
    Route::get('/barang/tambah', [Seller\ProductController::class, 'create'])->name('products.create');
    Route::post('/barang', [Seller\ProductController::class, 'store'])->name('products.store');
    Route::get('/barang/{product:id}/ubah', [Seller\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/barang/{product:id}', [Seller\ProductController::class, 'update'])->name('products.update');
    Route::delete('/barang/{product:id}', [Seller\ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/barang/{product:id}/ajukan', [Seller\ProductController::class, 'submit'])->name('products.submit');
    Route::post('/barang/{product:id}/nonaktif', [Seller\ProductController::class, 'deactivate'])->name('products.deactivate');
    Route::post('/barang/{product:id}/aktif', [Seller\ProductController::class, 'activate'])->name('products.activate');

    Route::get('/penjualan', [Seller\SalesController::class, 'index'])->name('sales');
    Route::get('/pesanan', [Seller\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:code}', [Seller\OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order:code}/konfirmasi', [Seller\OrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/pesanan/{order:code}/tolak', [Seller\OrderController::class, 'reject'])->name('orders.reject');
    Route::post('/pesanan/{order:code}/kirim', [Seller\OrderController::class, 'ship'])->name('orders.ship');
    Route::post('/pesanan/{order:code}/cod-diterima', [Seller\OrderController::class, 'codPaid'])->name('orders.cod-paid');
    Route::post('/pesanan/{order:code}/cod-gagal', [Seller\OrderController::class, 'codFailed'])->name('orders.cod-failed');
});

// Admin
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/verifikasi-penjual', [Admin\VerificationController::class, 'index'])->name('verifications.index');
    Route::get('/verifikasi-penjual/{verification}', [Admin\VerificationController::class, 'show'])->name('verifications.show');
    Route::post('/verifikasi-penjual/{verification}/kirim-kode', [Admin\VerificationController::class, 'sendCode'])->name('verifications.send-code');
    Route::post('/verifikasi-penjual/{verification}/setujui', [Admin\VerificationController::class, 'approve'])->name('verifications.approve');
    Route::post('/verifikasi-penjual/{verification}/tolak', [Admin\VerificationController::class, 'reject'])->name('verifications.reject');

    Route::get('/moderasi', [Admin\ModerationController::class, 'index'])->name('moderation.index');
    Route::get('/moderasi/{product:id}', [Admin\ModerationController::class, 'show'])->name('moderation.show');
    Route::post('/moderasi/{product:id}/setujui', [Admin\ModerationController::class, 'approve'])->name('moderation.approve');
    Route::post('/moderasi/{product:id}/tolak', [Admin\ModerationController::class, 'reject'])->name('moderation.reject');

    Route::get('/laporan', [Admin\ComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/laporan/{complaint}/putuskan', [Admin\ComplaintController::class, 'decide'])->name('complaints.decide');

    Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('/pengguna/{user}/tangguhkan', [Admin\UserController::class, 'suspend'])->name('users.suspend');
    Route::post('/pengguna/{user}/pulihkan', [Admin\UserController::class, 'restore'])->name('users.restore');

    Route::get('/log', [Admin\LogController::class, 'index'])->name('logs.index');

    Route::get('/barang', [Admin\OversightController::class, 'products'])->name('products.index');
    Route::post('/barang/{product:id}/turunkan', [Admin\OversightController::class, 'takeDown'])->name('products.takedown');
    Route::get('/pesanan', [Admin\OversightController::class, 'orders'])->name('orders.index');
    Route::get('/pengaturan', [Admin\OversightController::class, 'settings'])->name('settings.edit');
    Route::put('/pengaturan', [Admin\OversightController::class, 'updateSettings'])->name('settings.update');

    Route::get('/kategori', [Admin\MasterDataController::class, 'categories'])->name('categories.index');
    Route::post('/kategori', [Admin\MasterDataController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{category}', [Admin\MasterDataController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/kategori/{category}', [Admin\MasterDataController::class, 'destroyCategory'])->name('categories.destroy');
    Route::get('/kendaraan', [Admin\MasterDataController::class, 'vehicles'])->name('vehicles.index');
    Route::post('/kendaraan/merek', [Admin\MasterDataController::class, 'storeBrand'])->name('vehicles.brand.store');
    Route::post('/kendaraan/model', [Admin\MasterDataController::class, 'storeModel'])->name('vehicles.model.store');
    Route::put('/kendaraan/model/{model}', [Admin\MasterDataController::class, 'updateModel'])->name('vehicles.model.update');
    Route::delete('/kendaraan/model/{model}', [Admin\MasterDataController::class, 'destroyModel'])->name('vehicles.model.destroy');
});
