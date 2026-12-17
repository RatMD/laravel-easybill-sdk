---
description: "Track outgoing email, fax and postal deliveries after sending a document."
---

# Post boxes

~~~php
use Rat\EasyBill\Resources\PostBoxResource;

$api = app(PostBoxResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/post-boxes</ResourcePath>

Fetch one page of post boxes. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `type`, `status`, `document_id`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['document_id' => 41]);
~~~

## read()

<ResourcePath method="GET">/post-boxes/{id}</ResourcePath>

Retrieve a post box entry by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## delete()

<ResourcePath method="DELETE">/post-boxes/{id}</ResourcePath>

Remove the post box entry. A message already delivered cannot be recalled.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
