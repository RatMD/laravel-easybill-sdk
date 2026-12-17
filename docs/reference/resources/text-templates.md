---
description: "Store reusable text for documents and messages."
---

# Text templates

~~~php
use Rat\EasyBill\Resources\TextTemplateResource;

$api = app(TextTemplateResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`. Field filters [run locally](/guide/queries#local-filters) and load all pages.

## list()

<ResourcePath method="GET">/text-templates</ResourcePath>

Fetch one page of text templates. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['page' => 1, 'limit' => 25]);
~~~

## create()

<ResourcePath method="POST">/text-templates</ResourcePath>

Give the template a title and provide the reusable text.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create(['title' => 'Title', 'text' => 'Body']);
~~~

## read()

<ResourcePath method="GET">/text-templates/{id}</ResourcePath>

Retrieve a text template by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/text-templates/{id}</ResourcePath>

Save changes to the selected text template and use the returned record.

`update(int $id, array $payload, array $params = []): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, ['title' => 'Title', 'text' => 'Body']);
~~~

## delete()

<ResourcePath method="DELETE">/text-templates/{id}</ResourcePath>

Remove the selected text template by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
