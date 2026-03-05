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

// --- ROUTE KERANJANG BELANJA (CART) ---

Route::get('/cart', [CartController::class, 'index'])->name('cart.index'); 
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.destroy');


Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/category/{slug}', [CatalogController::class, 'category'])->name('category.detail');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin/orders/{order}/print', [InvoiceController::class, 'download'])->name('admin.invoices.print');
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
    // PORTAL KURIR
    Route::get('/courier-dashboard', [CourierController::class, 'dashboard'])->name('courier.dashboard');
    Route::post('/courier/complete/{shipment}', [CourierController::class, 'completeDelivery'])->name('courier.complete');

    // Pengajuan Retur Pesanan
    Route::post('/orders/{order}/return', [OrderReturnController::class, 'store'])->name('orders.return');

});
Route::get('/product/{slug}', [CatalogController::class, 'product'])
    ->name('product.detail');

require __DIR__.'/auth.php';
