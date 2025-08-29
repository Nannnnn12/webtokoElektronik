<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use Illuminate\Support\Facades\Route;

Route::get('/homepage', function () {
    return view('pages.homepage');
})->name('homepage');

Route::prefix('dashboard')->name('dashboard.')->group(function() {
    Route::get('/', function () {
    return view('pages.admin.dashboard');
})->name('dashboard');
});


Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');     // list produk
    Route::get('/products-page', [ProductController::class, 'productPage'])->name('productPage');     // list produk
    Route::get('/products-page/product-detail/{product}', [ProductController::class, 'show'])->name('show'); // detail produk
});

Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
});

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/', [CartController::class, 'store'])->name('store'); // ✅ cukup '/'
    Route::patch('/{id}', [CartController::class, 'update'])->name('update');
    Route::delete('/{id}', [CartController::class, 'destroy'])->name('destroy');
});


Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');      // riwayat order
    Route::get('/checkout', [OrderController::class, 'showCheckoutForm'])->name('showForm');      // riwayat order
    Route::post('/', [OrderController::class, 'store'])->name('store');     // buat order (checkout)
    Route::get('/{order}', [OrderController::class, 'show'])->name('show'); // detail order
});

Route::prefix('order-items')->name('order-items.')->group(function () {
    Route::post('/', [OrderItemController::class, 'store'])->name('store');     // simpan item ke order
    Route::patch('/{id}', [OrderItemController::class, 'update'])->name('update');
    Route::delete('/{id}', [OrderItemController::class, 'destroy'])->name('destroy');
});

Route::get('/success', function () {
    return view('pages.success');
})->name('success');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
