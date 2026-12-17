---
description: "Find customers and suppliers by name, address or number. A single record can have both roles."
---

# Customers

~~~php
use Rat\EasyBill\Resources\CustomerResource;

$api = app(CustomerResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/customers</ResourcePath>

Fetch one page of customers. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `contactType`, `group_id`, `additional_group_id`, `number`, `country`, `zip_code`, `emails`, `first_name`, `last_name`, `company_name`, `created_at`, `sort`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['country' => 'DE', 'limit' => 25]);
~~~

## create()

<ResourcePath method="POST">/customers</ResourcePath>

Pass the customer fields first. Use the second argument to select CUSTOMER, SUPPLIER or both roles.

`create(array $payload, array $params = []): array`

Optional query parameters are `type`.

HTTP 201 returns an associative array.

~~~php
$record = $api->create([
    'company_name' => 'Example',
    'last_name' => 'Doe',
]);
~~~

## search()

<ResourcePath method="GET">/customers/search</ResourcePath>

Run a full-text search. Pass a non-empty term first and optional paging parameters second.

`search(string $term, array $query = []): array`

Optional query parameters are `limit`, `page`, `contactType`.

HTTP 200 returns an associative array.

~~~php
$page = $api->search('Example', ['limit' => 10]);
~~~

## read()

<ResourcePath method="GET">/customers/{id}</ResourcePath>

Retrieve a customer by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/customers/{id}</ResourcePath>

Changing bank or mandate fields may affect a linked SEPA mandate. Check its status after saving.

`update(int $id, array $payload, array $params = []): array`

Optional query parameters are `type`.

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, [
    'company_name' => 'Example',
    'last_name' => 'Doe',
]);
~~~

## delete()

<ResourcePath method="DELETE">/customers/{id}</ResourcePath>

Remove the selected customer by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

## transferSepaMandate()

<ResourcePath method="POST">/customers/{id}/sepa-mandate/transfer</ResourcePath>

Send the stored SEPA mandate to the connected payment provider. Check the returned mandate status before proceeding.

`transferSepaMandate(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->transferSepaMandate(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
