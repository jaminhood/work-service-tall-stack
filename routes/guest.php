<?php

use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

Route::view('/', 'welcome')->name('home');

Volt::route('orders/{order:order_reference}/pay/{payment}', 'pages.frontend.payment-page')->name('orders.pay')->middleware('signed');
Route::post('/webhooks/payment', [PaymentController::class, 'handle']); // Paystack/Flutterwave etc.
// AUTO-GENERATED-ROUTES
