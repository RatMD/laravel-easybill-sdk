---
description: "Register an HTTPS endpoint for selected easybill events and maintain its subscription."
---

# Webhooks

See [Receive webhooks](/guide/webhooks) to enable the Laravel endpoint and register event listeners.

~~~php
use Rat\EasyBill\Resources\WebhookResource;

$api = app(WebhookResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`. Field filters [run locally](/guide/queries#local-filters) and load all pages.

## list()

<ResourcePath method="GET">/webhooks</ResourcePath>

Fetch one page of webhooks. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['page' => 1, 'limit' => 25]);
~~~

## create()

<ResourcePath method="POST">/webhooks</ResourcePath>

Choose the destination, content type and event names. Load the shared secret from application configuration.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create([
    'url' => 'https://example.invalid/hooks',
    'content_type' => 'json',
    'secret' => config('easybill-sdk.webhook.secret'),
    'events' => ['customer.create'],
    'description' => 'Example',
]);
~~~

## read()

<ResourcePath method="GET">/webhooks/{id}</ResourcePath>

Retrieve a webhook by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/webhooks/{id}</ResourcePath>

Save changes to the selected webhook and use the returned record.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, [
    'url' => 'https://example.invalid/hooks',
    'content_type' => 'json',
    'secret' => config('easybill-sdk.webhook.secret'),
    'events' => ['customer.create'],
    'description' => 'Example',
]);
~~~

## delete()

<ResourcePath method="DELETE">/webhooks/{id}</ResourcePath>

Remove the selected webhook by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
