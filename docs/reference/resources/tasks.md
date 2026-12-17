---
description: "Manage work items with a status, priority and optional links to customers or projects."
---

# Tasks

~~~php
use Rat\EasyBill\Resources\TaskResource;

$api = app(TaskResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`. Field filters [run locally](/guide/queries#local-filters) and load all pages.

## list()

<ResourcePath method="GET">/tasks</ResourcePath>

Fetch one page of tasks. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['page' => 1, 'limit' => 25]);
~~~

## create()

<ResourcePath method="POST">/tasks</ResourcePath>

Provide a name and initial status. Optionally link the task to a project or customer.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create([
    'name' => 'Check invoice',
    'status' => 'WAITING',
]);
~~~

## read()

<ResourcePath method="GET">/tasks/{id}</ResourcePath>

Retrieve a task by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/tasks/{id}</ResourcePath>

Save changes to the selected task and use the returned record.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, [
    'name' => 'Check invoice',
    'status' => 'WAITING',
]);
~~~

## delete()

<ResourcePath method="DELETE">/tasks/{id}</ResourcePath>

Remove the selected task by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
