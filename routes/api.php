<?php

use App\Http\Controllers\Payment\SePayWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/sepay/webhook', [SePayWebhookController::class, 'handle'])->name('sepay.webhook');
