---
description: "Track work for a customer, including its status, budget and due date."
---

# Projects

~~~php
use Rat\EasyBill\Resources\ProjectResource;

$api = app(ProjectResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/projects</ResourcePath>

Fetch one page of projects. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `customer_id`, `status`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['status' => 'OPEN']);
~~~

## create()

<ResourcePath method="POST">/projects</ResourcePath>

Set a project name. Use the returned ID to link time entries and tasks.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create(['name' => 'Example']);
~~~

## read()

<ResourcePath method="GET">/projects/{id}</ResourcePath>

Retrieve a project by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/projects/{id}</ResourcePath>

Save changes to the selected project and use the returned record.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, ['name' => 'Example']);
~~~

## delete()

<ResourcePath method="DELETE">/projects/{id}</ResourcePath>

Remove the selected project by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
