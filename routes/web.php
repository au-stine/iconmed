<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\BotController;

Route::get('/', function () {
    return view('welcome');
});

// Safaricom posts here. Outside the auth group by necessity, and CSRF-exempt
// (see bootstrap/app.php). The handler re-queries Daraja rather than trusting
// the request body, so an unauthenticated POST cannot mark an order paid.
Route::post('/mpesa/callback', [MpesaController::class, 'callback'])->name('mpesa.callback');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Products
    Route::resource('products', ProductController::class);

    // Shopping Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/add/{id}', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
  

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Generated documents (PDF). Order-scoped ones are gated by OrderPolicy
    // on both ownership and admin approval.
    Route::get('/orders/{order}/invoice', [DocumentController::class, 'invoice'])->name('orders.invoice');
    Route::get('/orders/{order}/cash-sale', [DocumentController::class, 'cashSale'])->name('orders.cash-sale');
    Route::get('/orders/{order}/delivery-note', [DocumentController::class, 'deliveryNote'])->name('orders.delivery-note');
    Route::post('/inventory/export', [DocumentController::class, 'inventory'])->name('inventory.export');

    // Browser polls this for the M-Pesa outcome; it re-queries Daraja.
    Route::get('/orders/{order}/payment-status', [MpesaController::class, 'status'])->name('orders.payment-status');


    // AI Bot
    Route::get('/bot', [BotController::class, 'index'])->name('bot.index');
    Route::post('/bot/chat', [BotController::class, 'chat'])->name('bot.chat');
    Route::post('/bot/send', [App\Http\Controllers\BotController::class, 'chat'])->name('bot.send');
});

require __DIR__.'/auth.php';