---
description: "Create invoices, quotes and other sales documents. Review a draft before finalizing, sending or converting it."
---

# Documents

~~~php
use Rat\EasyBill\Resources\DocumentResource;

$api = app(DocumentResource::class);
~~~

[Query helpers](/guide/queries) include `find()`, `first()`, `findOneBy()`, `paginate()`, `all()` and `findBy()`.

## list()

<ResourcePath method="GET">/documents</ResourcePath>

Fetch one page of documents. Read the records from `items`.

`list(array $query = []): array`

Optional query parameters are `limit`, `page`, `type`, `is_draft`, `is_archive`, `customer_id`, `project_id`, `ref_id`, `document_date`, `due_date`, `paid_at`, `title`, `number`, `cancel_id`, `fulfillment_country`, `vat_country`, `shipping_country`, `status`, `edited_at`, `sort`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['type' => 'INVOICE', 'is_draft' => '1']);
~~~

## create()

<ResourcePath method="POST">/documents</ResourcePath>

Create a draft for an existing customer. See [Issue an invoice](/guide/invoices) for an example with line items.

`create(array $payload, array $params = []): array`

HTTP 201 returns an associative array.

~~~php
$record = $api->create(['type' => 'INVOICE', 'customer_id' => 8]);
~~~

## search()

<ResourcePath method="GET">/documents/search</ResourcePath>

Run a full-text search. Pass a non-empty term first and optional paging parameters second.

`search(string $term, array $query = []): array`

Optional query parameters are `limit`, `page`.

HTTP 200 returns an associative array.

~~~php
$page = $api->search('Example', ['limit' => 10]);
~~~

## read()

<ResourcePath method="GET">/documents/{id}</ResourcePath>

Retrieve a document by ID. A missing record raises `ResourceNotFoundException`.

`read(int $id): array`

HTTP 200 returns an associative array.

~~~php
$record = $api->read(41);
~~~

## update()

<ResourcePath method="PUT">/documents/{id}</ResourcePath>

Update document details. Supplying `file_format_config` replaces the format list.

`update(int $id, array $payload, array $params = []): array`

Optional query parameters are `refresh_customer_data`, `reason_for_change`.

HTTP 200 returns an associative array.

~~~php
$record = $api->update(41, ['type' => 'INVOICE', 'customer_id' => 8]);
~~~

## delete()

<ResourcePath method="DELETE">/documents/{id}</ResourcePath>

Delete a draft. Use `cancel()` for a finalized invoice.

`delete(int $id): bool`

HTTP 204 returns `true`.

~~~php
$success = $api->delete(41);
~~~

## done()

<ResourcePath method="PUT">/documents/{id}/done</ResourcePath>

Finalize a reviewed draft. Recurring documents cannot be finalized this way.

`done(int $id, array $query = []): array`

Optional query parameters are `reason_for_change`.

HTTP 200 returns an associative array.

~~~php
$record = $api->done(41);
~~~

## cancel()

<ResourcePath method="POST">/documents/{id}/cancel</ResourcePath>

Create a cancellation document for an invoice, credit or pro forma invoice. Keep the returned cancellation ID.

`cancel(int $id, array $query = []): array`

Optional query parameters are `pdf_template`, `document_date`, `use_text_from_template`.

HTTP 200 returns an associative array.

~~~php
$record = $api->cancel(41);
~~~

## send()

<ResourcePath method="POST">/documents/{id}/send/{type}</ResourcePath>

Send a finalized document by email, fax or post. Check the recipient and channel before calling this method.

`send(int $id, SendType $type, array $payload): bool`

HTTP 204 returns `true`.

~~~php
use Rat\EasyBill\Enums\SendType;

$success = $api->send(41, SendType::EMAIL, ['to' => 'test@example.invalid']);
~~~

## pdf()

<ResourcePath method="GET">/documents/{id}/pdf</ResourcePath>

Get the standard PDF, regardless of other stored formats.

`pdf(int $id): string`

HTTP 200 returns raw bytes.

~~~php
$bytes = $api->pdf(41);
~~~

## download()

<ResourcePath method="GET">/documents/{id}/download</ResourcePath>

Request a stored format with the Accept header. The default is application/pdf. An unavailable format produces HTTP 406.

`download(int $id, DownloadFormat|string $accept = DownloadFormat::PDF): string`

HTTP 200 returns raw bytes.

~~~php
use Rat\EasyBill\Enums\DownloadFormat;

$bytes = $api->download(41, DownloadFormat::XRECHNUNG_3_0_1);
~~~

## jpg()

<ResourcePath method="GET">/documents/{id}/jpg</ResourcePath>

Download a JPEG preview. Use offset and limit to select pages.

`jpg(int $id, array $query = []): string`

Optional query parameters are `offset`, `limit`.

HTTP 200 returns raw bytes.

~~~php
$bytes = $api->jpg(41, ['offset' => 0, 'limit' => 1]);
~~~

## convert()

<ResourcePath method="POST">/documents/{id}/{type}</ResourcePath>

Create a related document of the requested target type. The available conversions depend on the source document.

`convert(int $id, DocumentTargetType $type, array $query = []): array`

Optional query parameters are `pdf_template`.

HTTP 201 returns an associative array.

~~~php
use Rat\EasyBill\Enums\DocumentTargetType;

$record = $api->convert(41, DocumentTargetType::DUNNING);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
