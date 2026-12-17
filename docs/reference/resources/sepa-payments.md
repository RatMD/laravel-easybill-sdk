---
description: "Prepare transfer or direct debit records for bank export. Creating a record does not move money."
---

# SEPA payments

~~~php
use Rat\EasyBill\Resources\SEPAPaymentResource;

$api = app(SEPAPaymentResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/sepa-payments</ResourcePath>

Fetch one page of SEPA payments. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `document_id`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['document_id' => 41]);
~~~

## create()

<ResourcePath method="POST">/sepa-payments</ResourcePath>

Prepare an export record using the mandate reference, signature date and debtor details.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create([
    'document_id' => 8,
    'amount' => 1000,
    'debitor_name' => 'Example',
    'debitor_iban' => $debtorIban,
    'mandate_id' => 'A1',
    'mandate_date_of_signature' => '2026-01-01',
    'local_instrument' => 'CORE',
    'sequence_type' => 'OOFF',
    'reference' => 'Test',
]);
~~~

## read()

<ResourcePath method="GET">/sepa-payments/{id}</ResourcePath>

Retrieve a SEPA payment by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/sepa-payments/{id}</ResourcePath>

Edit payment details before the record is exported.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, [
    'document_id' => 8,
    'amount' => 1000,
    'debitor_name' => 'Example',
    'debitor_iban' => $debtorIban,
    'mandate_id' => 'A1',
    'mandate_date_of_signature' => '2026-01-01',
    'local_instrument' => 'CORE',
    'sequence_type' => 'OOFF',
    'reference' => 'Test',
]);
~~~

## delete()

<ResourcePath method="DELETE">/sepa-payments/{id}</ResourcePath>

Remove the selected SEPA payment by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
