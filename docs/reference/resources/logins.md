---
description: "Look up administrators and assistants. Use their IDs to filter records by the responsible user."
---

# Logins

~~~php
use Rat\EasyBill\Resources\LoginResource;

$api = app(LoginResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`. Field filters [run locally](/guide/queries#local-filters) and load all pages.

## list()

<ResourcePath method="GET">/logins</ResourcePath>

Fetch one page of logins. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['page' => 1, 'limit' => 25]);
~~~

## read()

<ResourcePath method="GET">/logins/{id}</ResourcePath>

Retrieve a login by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
