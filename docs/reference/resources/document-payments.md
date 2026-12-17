---
description: "Record payments against an existing document and retrieve them by document ID or reference."
---

# Document payments

~~~php
use Rat\EasyBill\Resources\DocumentPaymentResource;

$api = app(DocumentPaymentResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/document-payments</ResourcePath>

Fetch one page of document payments. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `document_id`, `payment_at`, `reference`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['document_id' => 41]);
~~~

## create()

<ResourcePath method="POST">/document-payments</ResourcePath>

Record the payment amount in the smallest currency unit. Use the document ID, not its printed invoice number.

`create(array $payload, array $query = []): array`

Optional query parameters are `paid`.

HTTP 201 returns an associative array.

~~~php
$record = $api->create(['document_id' => 8, 'amount' => 1000]);
~~~

## read()

<ResourcePath method="GET">/document-payments/{id}</ResourcePath>

Retrieve a document payment by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## delete()

<ResourcePath method="DELETE">/document-payments/{id}</ResourcePath>

Remove the selected document payment by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
