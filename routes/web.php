<?php

use App\Http\Controllers\StripePaymentController;

Route::get('stripe', [StripePaymentController::class, 'stripe']);
Route::post('stripe', [StripePaymentController::class, 'stripePost'])->name('stripe.post');

Route::post('stripe', [StripePaymentController::class, 'stripePost'])->name('stripe.post');