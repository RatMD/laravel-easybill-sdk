---
description: "Review stock movements and record a change for a catalogue position."
---

# Stocks

~~~php
use Rat\EasyBill\Resources\StockResource;

$api = app(StockResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/stocks</ResourcePath>

Fetch one page of stocks. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `position_id`, `document_id`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['position_id' => 8]);
~~~

## create()

<ResourcePath method="POST">/stocks</ResourcePath>

Record a stock movement for the specified position ID.

`create(array $payload): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create(['position_id' => 8, 'stock_count' => 3]);
~~~

## read()

<ResourcePath method="GET">/stocks/{id}</ResourcePath>

Retrieve a stock movement by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
