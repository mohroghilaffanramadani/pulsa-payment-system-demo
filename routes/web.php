<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PulsaPaymentController;

Route::get('/', function () {
    return redirect()->route('pulsa.landing');
});

Route::get('/premium-content', [PulsaPaymentController::class, 'landing'])->name('pulsa.landing');
Route::post('/process-payment', [PulsaPaymentController::class, 'processPayment'])->name('pulsa.process');
Route::get('/processing/{contentId}', [PulsaPaymentController::class, 'processing'])->name('pulsa.processing');
Route::get('/payment-success', [PulsaPaymentController::class, 'success'])->name('pulsa.success');
Route::get('/payment-failed', [PulsaPaymentController::class, 'failed'])->name('pulsa.failed');
Route::get('/premium-content/{id}', [PulsaPaymentController::class, 'showContent'])->name('premium.content');
