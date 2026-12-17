---
description: "Organize catalogue entries into groups that can share a customer discount."
---

# Position groups

~~~php
use Rat\EasyBill\Resources\PositionGroupResource;

$api = app(PositionGroupResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`. Field filters [run locally](/guide/queries#local-filters) and load all pages.

## list()

<ResourcePath method="GET">/position-groups</ResourcePath>

Fetch one page of position groups. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['page' => 1, 'limit' => 25]);
~~~

## create()

<ResourcePath method="POST">/position-groups</ResourcePath>

Provide a group number and name. Use the returned ID for position group discounts.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create(['number' => '3', 'name' => 'Retail']);
~~~

## read()

<ResourcePath method="GET">/position-groups/{id}</ResourcePath>

Retrieve a position group by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/position-groups/{id}</ResourcePath>

Save changes to the selected position group and use the returned record.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, ['number' => '3', 'name' => 'Retail']);
~~~

## delete()

<ResourcePath method="DELETE">/position-groups/{id}</ResourcePath>

Remove the selected position group by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
