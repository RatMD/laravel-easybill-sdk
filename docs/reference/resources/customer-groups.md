---
description: "Organize customers into groups. Pass a group ID to the customer list to see its members."
---

# Customer groups

~~~php
use Rat\EasyBill\Resources\CustomerGroupResource;

$api = app(CustomerGroupResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`. Field filters [run locally](/guide/queries#local-filters) and load all pages.

## list()

<ResourcePath method="GET">/customer-groups</ResourcePath>

The API supports paging only. Use `$api->findBy(['name' => 'Retail'])` to filter groups locally.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['page' => 1, 'limit' => 25]);
~~~

## create()

<ResourcePath method="POST">/customer-groups</ResourcePath>

Provide a group name and number. Use the returned ID in the group_id field on a customer.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create(['number' => '1', 'name' => 'Retail']);
~~~

## read()

<ResourcePath method="GET">/customer-groups/{id}</ResourcePath>

Retrieve a customer group by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/customer-groups/{id}</ResourcePath>

Save changes to the selected customer group and use the returned record.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, ['number' => '1', 'name' => 'Retail']);
~~~

## delete()

<ResourcePath method="DELETE">/customer-groups/{id}</ResourcePath>

Remove the selected customer group by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
