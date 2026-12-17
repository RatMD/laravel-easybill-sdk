---
description: "Manage individual contacts under a customer. Each call needs the parent customer ID."
---

# Contacts

~~~php
use Rat\EasyBill\Resources\ContactResource;

$api = app(ContactResource::class);
~~~

## list()

<ResourcePath method="GET">/customers/{customerId}/contacts</ResourcePath>

Fetch one page of contacts. Read the records from `items`.

`list(int $customerId, array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(41, ['page' => 1, 'limit' => 25]);
~~~

## create()

<ResourcePath method="POST">/customers/{customerId}/contacts</ResourcePath>

Add a contact under the specified customer. Include the street and city in the payload.

`create(int $customerId, array $payload): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->create(41, ['city' => 'Berlin', 'street' => 'Teststr. 15']);
~~~

## read()

<ResourcePath method="GET">/customers/{customerId}/contacts/{id}</ResourcePath>

Supply the customer ID first, followed by the contact ID.

`read(int $customerId, int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41, 42);
~~~

## update()

<ResourcePath method="PUT">/customers/{customerId}/contacts/{id}</ResourcePath>

Save changes to the selected contact and use the returned record.

`update(int $customerId, int $id, array $payload): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, 42, ['city' => 'Berlin', 'street' => 'Teststr. 15']);
~~~

## delete()

<ResourcePath method="DELETE">/customers/{customerId}/contacts/{id}</ResourcePath>

Remove the selected contact by ID.

`delete(int $customerId, int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41, 42);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
