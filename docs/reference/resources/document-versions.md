---
description: "Inspect a document’s revision history and download a file from a specific version."
---

# Document versions

~~~php
use Rat\EasyBill\Resources\DocumentVersionResource;

$api = app(DocumentVersionResource::class);
~~~

## list()

<ResourcePath method="GET">/documents/{id}/versions</ResourcePath>

Fetch one page of document versions. Read the records from `items`.

`list(int $id, array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(41, ['page' => 1, 'limit' => 25]);
~~~

## read()

<ResourcePath method="GET">/documents/{id}/versions/{versionId}</ResourcePath>

Read a historical version and inspect its items before choosing a file to download.

`read(int $id, int $versionId): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41, 42);
~~~

## download()

<ResourcePath method="GET">/documents/{id}/versions/{versionId}/items/{versionItemId}/download</ResourcePath>

Pass the document, version and version item IDs in that order to retrieve the stored PDF or XML.

`download(int $id, int $versionId, int $versionItemId): string`

HTTP 200 returns raw bytes.

~~~php
$bytes = $api->download(41, 42, 43);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
