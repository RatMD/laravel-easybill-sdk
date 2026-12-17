---
description: "Upload files and associate them with customers, projects or documents."
---

# Attachments

~~~php
use Rat\EasyBill\Resources\AttachmentResource;

$api = app(AttachmentResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`. Field filters [run locally](/guide/queries#local-filters) and load all pages.

## list()

<ResourcePath method="GET">/attachments</ResourcePath>

Fetch one page of attachments. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['page' => 1, 'limit' => 25]);
~~~

## upload()

<ResourcePath method="POST">/attachments</ResourcePath>

Pass a filename and raw bytes or an open stream. Save the returned attachment ID.

`upload(string $filename, mixed $contents): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->upload('invoice.pdf', $pdfBytes);
~~~

## read()

<ResourcePath method="GET">/attachments/{id}</ResourcePath>

Retrieve an attachment by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/attachments/{id}</ResourcePath>

Link an existing upload to a customer, project or document.

`update(int $id, array $payload): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, ['customer_id' => 8]);
~~~

## delete()

<ResourcePath method="DELETE">/attachments/{id}</ResourcePath>

Remove the selected attachment by ID.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

## content()

<ResourcePath method="GET">/attachments/{id}/content</ResourcePath>

Retrieve the file contents without decoding or modifying the bytes.

`content(int $id): string`

HTTP 200 returns raw bytes.

~~~php
$bytes = $api->content(41);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
