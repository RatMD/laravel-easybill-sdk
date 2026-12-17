---
description: "Upload supplier invoices and credit notes, review their extracted data and retrieve the original files."
---

# Incoming documents

Document and file IDs are UUID strings. Replace `$id` and `$fileId` with values from your account.

~~~php
use Rat\EasyBill\Resources\IncomingDocumentResource;

$api = app(IncomingDocumentResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/incoming-documents</ResourcePath>

Fetch one page of incoming documents. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `sort`, `created_at`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['page' => 1, 'limit' => 25]);
~~~

## upload()

<ResourcePath method="POST">/incoming-documents</ResourcePath>

Upload raw bytes or a stream. Processing continues in the background. Read the returned UUID again to check the status.

`upload(string $filename, mixed $contents): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->upload('invoice.pdf', $pdfBytes);
~~~

## search()

<ResourcePath method="GET">/incoming-documents/search</ResourcePath>

Run a full-text search. Pass a non-empty term first and optional paging parameters second.

`search(string $term, array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->search('Example', ['limit' => 10]);
~~~

## read()

<ResourcePath method="GET">/incoming-documents/{id}</ResourcePath>

Retrieve an incoming document by ID. A missing record raises `ResourceNotFoundException`.

`read(string $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read($id);
~~~

## update()

<ResourcePath method="PUT">/incoming-documents/{id}</ResourcePath>

Submit the fields you want to change while the document is editable.

`update(string $id, array $payload): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->update($id, ['document_type' => 'INVOICE']);
~~~

## delete()

<ResourcePath method="DELETE">/incoming-documents/{id}</ResourcePath>

This also deletes completed documents and their associated files. Verify the UUID first.

`delete(string $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete($id);
~~~

## done()

<ResourcePath method="PUT">/incoming-documents/{id}/done</ResourcePath>

Finish processing after reviewing the supplier and document type. easybill assigns the internal document number.

`done(string $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->done($id);
~~~

## files()

<ResourcePath method="GET">/incoming-documents/{id}/files</ResourcePath>

Get the file IDs associated with the incoming document.

`files(string $id, array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->files($id);
~~~

## downloadFile()

<ResourcePath method="GET">/incoming-documents/{id}/files/{fileId}/download</ResourcePath>

Download the original bytes using the document UUID and the file UUID.

`downloadFile(string $id, string $fileId): string`

HTTP 200 returns raw bytes.

~~~php
$bytes = $api->downloadFile($id, $fileId);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
