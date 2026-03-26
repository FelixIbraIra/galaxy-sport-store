<?php

use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\AddressController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\CatalogController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CourierController;
use App\Http\Controllers\Front\OrderReturnController;
use App\Http\Controllers\Admin\OwnerReportController;
use App\Http\Middleware\RoleBuyer; // <-- Import Middleware Baru Kita

// 1. ZONA KHUSUS INTERNAL (Kurir & Admin)
Route::middleware('auth')->group(function () {
    // Portal Kurir
    Route::get('/courier-dashboard', [CourierController::class, 'dashboard'])->name('courier.dashboard');
    Route::post('/courier/complete/{shipment}', [CourierController::class, 'completeDelivery'])->name('courier.complete');
    
    // Portal Admin Cetak Invoice
    Route::get('/admin/orders/{order}/print', [InvoiceController::class, 'download'])->name('admin.invoices.print');

    Route::get('/owner/report/pdf', [OwnerReportController::class, 'downloadPdf'])
    ->name('owner.report.pdf')
    ->middleware('auth');
});


// 2. ZONA BUYER / PUBLIK (Dijaga Ketat oleh RoleBuyer)
Route::middleware([RoleBuyer::class])->group(function () {
    
    // --- Halaman Publik (Tamu & Buyer Boleh Masuk) ---
    Route::get('/', [CatalogController::class, 'index'])->name('home');
    Route::get('/category/{slug}', [CatalogController::class, 'category'])->name('category.detail');
    Route::get('/product/{slug}', [CatalogController::class, 'product'])->name('product.detail');
    
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index'); 
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.destroy');

    // --- Halaman Private (Hanya Buyer yang Sudah Login Boleh Masuk) ---
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
        
        Route::get('/address/create', [AddressController::class, 'create'])->name('address.create');
        Route::post('/address/store', [AddressController::class, 'store'])->name('address.store');
        Route::get('/address/{address}/edit', [AddressController::class, 'edit'])->name('address.edit');
        Route::put('/address/{address}', [AddressController::class, 'update'])->name('address.update');
        Route::delete('/address/{address}', [AddressController::class, 'destroy'])->name('address.destroy');
        
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/my-orders', [OrderController::class, 'index'])->name('front.orders.index');
        Route::get('/my-orders/{id}', [OrderController::class, 'show'])->name('front.orders.show');
        
        Route::post('/orders/{order}/return', [OrderReturnController::class, 'store'])->name('orders.return');
    });
});

require __DIR__.'/auth.php';