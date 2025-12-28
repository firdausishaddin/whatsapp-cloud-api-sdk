<?php

use Illuminate\Support\Facades\Route;
use CloudApi\WhatsApp\Laravel\Http\Controllers\WebhookController;

Route::group([
    'prefix' => config('whatsapp.webhook.path', 'webhook/whatsapp'),
    'middleware' => config('whatsapp.webhook.middleware', ['api']),
], function () {
    // Webhook verification (GET)
    Route::get('/', [WebhookController::class, 'verify'])
        ->name('whatsapp.webhook.verify');

    // Webhook handler (POST)
    Route::post('/', [WebhookController::class, 'handle'])
        ->name('whatsapp.webhook.handle');
});
