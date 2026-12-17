<p align="center">
    <a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a>
</p>

<p align="center">
    <a href="https://laravel.com" target="_blank">Laravel</a> is an accessible and powerful <a href="http://php.net" target="_blank">PHP</a> web application framework with an expressive and elegant syntax.
</p>

---

A RAT easybill SDK for Laravel
==============================

> [!CAUTION]
> The SDK connects to the **live easybill API** by default. Creating, finalizing, sending
> or cancelling a document affects the configured account. The automated test suite runs offline.

Manage customers, issue invoices, record payments and receive easybill webhooks in Laravel.
The SDK provides 23 resource classes covering all 116 operations in the
[easybill REST API v1](https://www.easybill.de/api/) specification version 1.112.0.

- [Documentation Page](https://docs.rat.md/laravel-easybill-sdk/)
- [GitHub Pages mirror](https://ratmd.github.io/laravel-easybill-sdk/)
- [Configure authentication and separate accounts](https://docs.rat.md/laravel-easybill-sdk/guide/configuration.html)
- [Issue an invoice](https://docs.rat.md/laravel-easybill-sdk/guide/invoices.html)
- [Receive easybill webhooks](https://docs.rat.md/laravel-easybill-sdk/guide/webhooks.html)

## Features

- Bearer and Basic authentication with configurable timeouts and per-client request limits.
- Resource query helpers with Laravel collections, pagination and local filtering.
- Document creation, conversion, delivery, cancellation and version history.
- Multipart uploads and downloads for PDF, XRechnung and ZUGFeRD files.
- Optional Laravel webhook route with secret verification, duplicate detection and queued processing.
- A generic webhook event and 30 event classes for specific notifications.

## Requirements

- PHP ≥ 8.2
- Laravel 11, 12 or 13
- An easybill API key for live REST requests

> [!TIP]
> Use a shared Laravel cache when multiple workers handle requests for the same account.
> For asynchronous [webhook processing](docs/guide/webhooks.md#queue-and-duplicate-handling),
> configure a queue connection and run a worker.

## Installation

Install the package from your Laravel application directory.

```bash
composer require rat.md/laravel-easybill-sdk
```

Laravel discovers the service provider automatically. To customize the configuration,
publish the optional `config/easybill-sdk.php` file.

```bash
php artisan vendor:publish --tag="easybill-sdk-config"
```

Set `EASYBILL_API_KEY` in your application's `.env` file. The remaining settings are optional.

```dotenv
EASYBILL_API_KEY=
EASYBILL_LIMIT=10
EASYBILL_TIMEOUT=30
EASYBILL_CONNECT_TIMEOUT=5
EASYBILL_LOCALE=de
```

## Basic Usage

Resolve a resource from the Laravel container to use the configured client.
This example reads the first page of invoices.

```php
use Rat\EasyBill\Enums\DocumentType;
use Rat\EasyBill\Resources\DocumentResource;

$documents = app(DocumentResource::class);
$page = $documents->list([
    'type' => DocumentType::INVOICE,
    'page' => 1,
    'limit' => 25,
]);

$invoices = $page['items'];
```

Use [query helpers](docs/guide/queries.md) for lookups and Laravel pagination.

```php
use Rat\EasyBill\Resources\CustomerResource;

$customers = app(CustomerResource::class);
$customer = $customers->find(42); // Returns null on HTTP 404.
$page = $customers->paginate(['country' => 'DE', 'page' => 1, 'limit' => 25]);
$names = $page->getCollection()->pluck('company_name');
```

Prefer `paginate()` for large lists. `all()` and `findBy()` collect every remaining page in memory.
On endpoints that only support paging, field filters require loading all pages first.

See [Using resources](docs/guide/usage.md) and [Working with files](docs/guide/files.md)
for more examples.

## Authentication and request handling

A single API key selects Bearer authentication. For Basic authentication, set `api_key`
in the published configuration to `[env('EASYBILL_EMAIL'), env('EASYBILL_API_KEY')]`.
Keep credentials out of source control.

For a separate account, pass a dedicated client to the resource.

```php
use Rat\EasyBill\Client;
use Rat\EasyBill\Resources\DocumentResource;

$client = new Client(apiKey: $accountKey, locale: 'de', requestLimit: 60);
$documents = new DocumentResource($client);
```

`requestLimit` overrides `EASYBILL_LIMIT` in requests per minute. Clients using the same
API key share a counter. Set the limit to `0` to disable local counting. The API still
enforces its own limit.

Resource methods return arrays for JSON, raw bytes for downloads and `true` for empty
success responses. Catch `Rat\EasyBill\Exceptions\RequestException` or a more specific
[exception](docs/guide/errors.md). The SDK does not retry writes automatically.

To receive webhooks, set `EASYBILL_WEBHOOK_ROUTES=true` and configure a dedicated
`EASYBILL_WEBHOOK_SECRET`. Register the HTTPS URL generated by
`route('easybill-sdk.webhook.notify')` in easybill with the same secret.
The [webhook guide](docs/guide/webhooks.md) covers listeners and separate accounts.

## Testing

Run the following commands from the SDK checkout. Pest 4 requires PHP 8.3 or later.

```sh
composer install
composer test
composer analyse
```

The [offline tests](docs/guide/testing.md) use Guzzle's mock handler for outgoing requests
and Laravel HTTP tests for incoming webhooks. They require no easybill credentials.
They verify request formats and response handling without exercising live business rules.

## Documentation

Read the [Getting Started guide](docs/guide/start.md), browse the
[resource reference](docs/reference/overview.md) or look up a REST path in the
[operation index](API-AUDIT.md).

Run the VitePress site locally from the package root.

```sh
npm ci
npm run dev
```

Use `npm run build` to generate the static site in `.vitepress/dist` and `npm run preview`
to check it under `/laravel-easybill-sdk/`. Set `DOCS_BASE` and `DOCS_CANONICAL` to change
the deployment path and canonical URL.

- [Documentation Page](https://docs.rat.md/laravel-easybill-sdk/)
- [GitHub Pages mirror](https://ratmd.github.io/laravel-easybill-sdk/)

## Changelog

See the [SDK changes](https://docs.rat.md/laravel-easybill-sdk/changelog/overview.html)
or the package [CHANGELOG](CHANGELOG.md).

## Copyright & License

Published under the [MIT License](LICENSE.md). \
Copyright © 2024 - 2026 Sam <sam@rat.md> (https://rat.md)

rat.md is an open-source initiative by pytesNET.

This independent SDK is not affiliated with or endorsed by easybill GmbH.
