<?php

use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Support\Facades\Route;

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/catalogue', [CatalogueController::class, 'index'])->name('catalogue');

Route::get('/panier', function () {
    return view('panier');
})->name('panier');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::get('/confirmation/{order:order_number}', [CheckoutController::class, 'confirmation'])->name('confirmation');

Route::prefix('api')->group(function () {
    Route::get('/delivery-zones', [CheckoutController::class, 'zones'])->name('api.delivery-zones');
    Route::post('/cart/sync', [CheckoutController::class, 'syncCart'])->name('api.cart.sync');
    Route::get('/cart/session', [CheckoutController::class, 'sessionCart'])->name('api.cart.session');
    Route::post('/cart/checkout', [CheckoutController::class, 'store'])->name('api.cart.checkout');
});

Route::get('/produits/{product:slug}', [ProductController::class, 'show'])->name('products.show');
