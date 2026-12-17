<?php declare(strict_types=1);

namespace Rat\EasyBill;

use Illuminate\Support\ServiceProvider as LaravelServiceProvider;

class ServiceProvider extends LaravelServiceProvider
{
    /**
     * Register easybill SDK application services.
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/easybill-sdk.php', 'easybill-sdk');

        $this->app->bind(Client::class, fn ($app) =>  new Client());
    }

    /**
     * Boot easybill SDK application services.
     * @return void
     */
    public function boot(): void
    {
        if (config('easybill-sdk.webhook.routes', false)) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/webhook.php');
        }

        $this->publishes([
            __DIR__ . '/../config/easybill-sdk.php' => config_path('easybill-sdk.php'),
        ], 'easybill-sdk-config');
    }
}
