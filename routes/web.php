<?php

use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\StoreSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CashierSaleController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StorefrontController;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Support\Facades\Route;

// ==================================================
// BERANDA
// ==================================================

Route::get('/', function () {
    return view('welcome', [
        'settings' => StoreSetting::current(),
    ]);
})->name('home');

Route::get('/promo', function () {
    return view('promo', [
        'settings' => StoreSetting::current(),
        'promoProducts' => Product::query()
            ->with(['promo' => fn ($query) => $query
                ->where('status', 'active')
                ->where('berakhir_pada', '>=', now())])
            ->where('status', 'active')
            ->where('stok', '>', 0)
            ->whereHas('promo', fn ($query) => $query
                ->where('status', 'active')
                ->where('berakhir_pada', '>=', now()))
            ->latest()
            ->get(),
    ]);
})->name('promo');

Route::get('/tentang-kami', function () {
    return view('about', [
        'settings' => StoreSetting::current(),
    ]);
})->name('about');

Route::get('/kontak-kami', function () {
    return view('contact', [
        'settings' => StoreSetting::current(),
    ]);
})->name('contact');

// ==================================================
// PRODUK
// ==================================================

Route::get('/produk', [StorefrontController::class, 'products'])->name('produk');

// ==================================================
// KERANJANG BELANJA
// ==================================================

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('keranjang');

Route::post('/keranjang/tambah', [CartController::class, 'add'])
    ->name('keranjang.tambah');

Route::get('/keranjang/lanjutkan-pembelian', [CartController::class, 'resumePendingPurchase'])
    ->middleware(['auth', 'role:customer'])
    ->name('keranjang.pending');

Route::put('/keranjang/{id}', [CartController::class, 'update'])
    ->name('keranjang.update');

Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])
    ->name('keranjang.hapus');

Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])
    ->name('keranjang.kosongkan');

// ==================================================
// CHECKOUT DAN DATA PELANGGAN
// ==================================================

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout');
Route::post('/checkout/proses', [CheckoutController::class, 'process'])
    ->name('checkout.proses');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/akun/dashboard', fn () => view('customer.dashboard'))
        ->name('customer.dashboard');
});

// ==================================================
// STRUK
// ==================================================

Route::get('/struk', [CheckoutController::class, 'receipt'])->name('struk');

// ==================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Keep old entry points working while routing everyone through the shared login.
Route::get('/admin/login', fn () => redirect()->route('login'))->name('admin.login');
Route::get('/kasir/login', fn () => redirect()->route('login'))->name('kasir.login');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin', [
        'settings' => StoreSetting::current(),
    ]))->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/settings', [StoreSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [StoreSettingController::class, 'update'])->name('settings.update');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/payment', [OrderController::class, 'confirmPayment'])
        ->name('orders.confirm-payment');
    Route::resource('promos', PromoController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
});

Route::middleware(['auth', 'role:cashier'])->group(function () {
    Route::get('/kasir/dashboard', [CashierController::class, 'dashboard'])
        ->name('kasir.dashboard');
    Route::get('/kasir/stok', [CashierController::class, 'stock'])
        ->name('kasir.stock.index');
    Route::post('/kasir/logout', [AuthController::class, 'logout'])
        ->name('kasir.logout');
    Route::get('/kasir/pesanan', [CashierController::class, 'orders'])
        ->name('kasir.orders.index');
    Route::patch('/kasir/pesanan/{order}/konfirmasi', [CashierController::class, 'confirmOrder'])
        ->name('kasir.orders.confirm');
    Route::get('/kasir/transaksi-baru', [CashierSaleController::class, 'create'])
        ->name('kasir.sales.create');
    Route::post('/kasir/keranjang', [CashierSaleController::class, 'addToCart'])
        ->name('kasir.cart.store');
    Route::patch('/kasir/keranjang', [CashierSaleController::class, 'updateCart'])
        ->name('kasir.cart.update');
    Route::delete('/kasir/keranjang', [CashierSaleController::class, 'removeFromCart'])
        ->name('kasir.cart.destroy');
    Route::post('/kasir/transaksi', [CashierSaleController::class, 'store'])
        ->name('kasir.sales.store');
    Route::get('/kasir/riwayat', [CashierSaleController::class, 'index'])
        ->name('kasir.sales.index');
    Route::get('/kasir/transaksi/{order}/struk', [CashierSaleController::class, 'receipt'])
        ->name('kasir.sales.receipt');
});

Route::get('/kasir', fn () => redirect()->route('kasir.dashboard'))->name('kasir');

// ROUTE PEMBAYARAN QRIS
Route::get('/pembayaran/qris', [CheckoutController::class, 'qris'])
    ->name('pembayaran.qris');

Route::post('/pembayaran/qris/konfirmasi', [CheckoutController::class, 'konfirmasiQris'])
    ->name('pembayaran.qris.konfirmasi');

Route::get('/pembayaran/transfer', [CheckoutController::class, 'onlinePayment'])
    ->name('pembayaran.online');
