<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Customer\ShopController;
use App\Http\Controllers\Customer\CartController;
use Illuminate\Support\Facades\Route;

// --- POV PUBLIC ---
Route::get('/', [ShopController::class, 'index'])->name('home');

// --- POV UMUM (Auth Only) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- POV CUSTOMER ---
Route::middleware(['auth', 'role:customer'])->prefix('customer')->group(function () {
    Route::get('/dashboard', function () {
        return view('customer.dashboard'); 
    })->name('customer.dashboard');

    Route::get('/katalog', [ShopController::class, 'index'])->name('customer.katalog');
    Route::get('/product/{slug}', [ShopController::class, 'show'])->name('customer.product.detail');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    Route::get('/orders', [ShopController::class, 'orders'])->name('customer.orders');
    Route::get('/orders/{id}', [ShopController::class, 'showOrder'])->name('customer.orders.detail');
    Route::patch('/orders/{id}/cancel', [ShopController::class, 'cancelOrder'])->name('customer.orders.cancel');
});

// --- POV ADMIN ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    
    // Manajemen Pesanan Admin
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    
    // TAMBAHKAN BARIS INI: Rute untuk melihat detail pesanan spesifik
    Route::get('/orders/{id}', [AdminController::class, 'showOrder'])->name('admin.orders.show'); 
    
    Route::patch('/orders/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.orders.update');
});

require __DIR__.'/auth.php';