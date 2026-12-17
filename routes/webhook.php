<?php declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Rat\EasyBill\Http\Controllers\WebhookController;

Route::prefix(config('easybill-sdk.webhook.prefix', 'easybill'))
    ->middleware(config('easybill-sdk.webhook.middleware', []))
    ->group(function () {
        Route::post('notify/{account?}', WebhookController::class)
            ->where('account', '[A-Za-z0-9_-]+')
            ->name('easybill-sdk.webhook.notify');
    });
