---
description: "Manage catalogue entries for products, services and reusable text."
---

# Positions

~~~php
use Rat\EasyBill\Resources\PositionResource;

$api = app(PositionResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/positions</ResourcePath>

Fetch one page of positions. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `type`, `number`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['type' => 'PRODUCT']);
~~~

## create()

<ResourcePath method="POST">/positions</ResourcePath>

Supply a catalogue number, description and sale price. Keep the ID for stock and discount operations.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create([
    'number' => 'A123',
    'description' => 'Example',
    'sale_price' => 1000,
]);
~~~

## search()

<ResourcePath method="GET">/positions/search</ResourcePath>

Run a full-text search. Pass a non-empty term first and optional paging parameters second.

`search(string $term, array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->search('Example', ['limit' => 10]);
~~~

## read()

<ResourcePath method="GET">/positions/{id}</ResourcePath>

Retrieve a position by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/positions/{id}</ResourcePath>

Save changes to the selected position and use the returned record.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, [
    'number' => 'A123',
    'description' => 'Example',
    'sale_price' => 1000,
]);
~~~

## delete()

<ResourcePath method="DELETE">/positions/{id}</ResourcePath>

Remove the selected position by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
