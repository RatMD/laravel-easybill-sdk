---
description: "Set a customer-specific discount for a single catalogue position."
---

# Position discounts

~~~php
use Rat\EasyBill\Resources\DiscountPositionResource;

$api = app(DiscountPositionResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/discounts/position</ResourcePath>

Fetch one page of position discounts. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `customer_id`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['customer_id' => 8]);
~~~

## create()

<ResourcePath method="POST">/discounts/position</ResourcePath>

Supply the customer ID and the individual position ID together with the discount.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create([
    'customer_id' => 8,
    'position_id' => 4,
    'discount' => 10,
]);
~~~

## read()

<ResourcePath method="GET">/discounts/position/{id}</ResourcePath>

Retrieve a position discount by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/discounts/position/{id}</ResourcePath>

Save changes to the selected position discount and use the returned record.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, [
    'customer_id' => 8,
    'position_id' => 4,
    'discount' => 10,
]);
~~~

## delete()

<ResourcePath method="DELETE">/discounts/position/{id}</ResourcePath>

Remove the selected position discount by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
