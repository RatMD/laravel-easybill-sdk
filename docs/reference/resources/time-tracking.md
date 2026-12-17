---
description: "Record working time and review entries by project, user or date range."
---

# Time tracking

~~~php
use Rat\EasyBill\Resources\TimeTrackingResource;

$api = app(TimeTrackingResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/time-trackings</ResourcePath>

Fetch one page of time tracking. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `login_id`, `project_id`, `date_from_at`, `date_thru_at`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['project_id' => 7]);
~~~

## create()

<ResourcePath method="POST">/time-trackings</ResourcePath>

Describe the work and optionally include the project ID and time range.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create(['description' => 'Example']);
~~~

## read()

<ResourcePath method="GET">/time-trackings/{id}</ResourcePath>

Retrieve a time entry by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/time-trackings/{id}</ResourcePath>

Save changes to the selected time entry and use the returned record.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, ['description' => 'Example']);
~~~

## delete()

<ResourcePath method="DELETE">/time-trackings/{id}</ResourcePath>

Remove the selected time entry by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
