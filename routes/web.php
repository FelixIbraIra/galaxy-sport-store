<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\AddressController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\CatalogController;
use App\Http\Controllers\Front\CartController;

// --- ROUTE KERANJANG BELANJA (CART) ---

Route::get('/cart', [CartController::class, 'index'])->name('cart.index'); 
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.destroy');


Route::get('/', [CatalogController::class, 'index'])->name('home');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/address/create', [AddressController::class, 'create'])->name('address.create');
    Route::post('/address/store', [AddressController::class, 'store'])->name('address.store');
    Route::get('/orders', [App\Http\Controllers\Front\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [App\Http\Controllers\Front\OrderController::class, 'show'])->name('orders.show');

});
Route::get('/product/{slug}', [CatalogController::class, 'product'])
    ->name('product.detail');

require __DIR__.'/auth.php';
