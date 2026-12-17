---
description: "Track individual units of a product and check which serial numbers are in use."
---

# Serial numbers

~~~php
use Rat\EasyBill\Resources\SerialNumberResource;

$api = app(SerialNumberResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/serial-numbers</ResourcePath>

Fetch one page of serial numbers. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `position_id`, `document_id`, `in_use`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['in_use' => false]);
~~~

## create()

<ResourcePath method="POST">/serial-numbers</ResourcePath>

Associate a serial number with a catalogue position. Save the ID separately from the serial number.

`create(array $payload): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->create(['serial_number' => 'A001', 'position_id' => 8]);
~~~

## read()

<ResourcePath method="GET">/serial-numbers/{id}</ResourcePath>

Retrieve a serial number by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## delete()

<ResourcePath method="DELETE">/serial-numbers/{id}</ResourcePath>

Remove the selected serial number by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
