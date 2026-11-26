
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;


// ======================================
// HALAMAN UTAMA
// ======================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ======================================
// KATALOG PRODUK
// ======================================

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product:slug}', [ProductController::class, 'show'])
    ->name('products.show');


// ======================================
// ROUTE KHUSUS PENJUAL
// ======================================

Route::middleware(['auth', 'role:penjual'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'seller'])
            ->name('dashboard');

        // Produk
        Route::get('/products', [ProductController::class, 'sellerProducts'])
            ->name('products');

        Route::resource('/products/manage', ProductController::class)
            ->except(['index', 'show'])
            ->names('products.manage')
            ->parameters(['manage' => 'product']);

        // Kategori
        Route::resource('/categories', CategoryController::class)
            ->except(['show']);

        // Daftar pesanan masuk
        Route::get('/orders', [OrderController::class, 'sellerOrders'])
            ->name('orders.index');

        // Detail pesanan penjual
        Route::get('/orders/{order}', [OrderController::class, 'sellerOrderDetail'])
            ->name('orders.show');

        // Update status pesanan
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');
    });


// ======================================
// ROUTE KHUSUS PEMBELI
// ======================================

Route::middleware(['auth', 'role:pembeli'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'buyer'])
            ->name('dashboard');

        // Keranjang
        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart');

        Route::post('/cart/add/{product}', [CartController::class, 'add'])
            ->name('cart.add');

        Route::patch('/cart/update/{cartItem}', [CartController::class, 'update'])
            ->name('cart.update');

        Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])
            ->name('cart.remove');

        // Checkout
        Route::get('/checkout', [OrderController::class, 'checkout'])
            ->name('checkout');

        Route::post('/checkout', [OrderController::class, 'store'])
            ->name('checkout.store');

        // Riwayat pesanan
        Route::get('/orders', [OrderController::class, 'buyerOrders'])
            ->name('orders');

        // Detail pesanan pembeli
        Route::get('/orders/{order}', [OrderController::class, 'buyerOrderDetail'])
            ->name('orders.show');

        // Batalkan pesanan
        Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancelOrder'])
            ->name('orders.cancel');

        // Konfirmasi pesanan diterima
        Route::patch('/orders/{order}/confirm', [OrderController::class, 'confirmReceived'])
            ->name('orders.confirm');

        // Invoice pesanan
        Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])
            ->name('orders.invoice');
    });


// ======================================
// AUTENTIKASI
// ======================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
