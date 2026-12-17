# Getting started

The SDK connects Laravel to the easybill REST API. Start with a read-only request or try the [offline example](./testing) without an account.

## Requirements

- PHP 8.2 or newer and Laravel 11, 12 or 13
- Composer
- An easybill API key for live requests

## Installation

Install the SDK from your Laravel application directory.

~~~sh
composer require rat.md/laravel-easybill-sdk
~~~

Laravel discovers the service provider automatically. Publishing the configuration is optional.

~~~sh
php artisan vendor:publish --tag=easybill-sdk-config
~~~

## First request

Add `EASYBILL_API_KEY` to the application's `.env` file. Keep the key out of source control. If your application caches configuration, refresh the cache after changing the value.

~~~php
use Rat\EasyBill\Resources\CustomerResource;

$page = app(CustomerResource::class)->list(['limit' => 5]);

foreach ($page['items'] as $customer) {
    echo $customer['display_name'] . PHP_EOL;
}
~~~

> [!IMPORTANT]
> The SDK uses the live API by default. Create, update, send and delete calls affect the configured account.

Continue with [configuration](./configuration), [resource usage](./usage) or the [API reference](/reference/overview).
