# Using resources

Each resource exposes the operations supported by its endpoint. Laravel injects the configured client when you resolve a resource through the container.

## List and filter

Pass filters and pagination options as an associative array. A list usually returns `items`, `page`, `pages`, `limit` and `total`. The [PDF template list](/reference/resources/pdf-templates) has no pagination.

~~~php
use Rat\EasyBill\Enums\DocumentType;
use Rat\EasyBill\Resources\DocumentResource;

$documents = app(DocumentResource::class);
$page = 1;

do {
    $result = $documents->list([
        'type' => DocumentType::INVOICE,
        'page' => $page,
        'limit' => 100,
    ]);

    foreach ($result['items'] as $invoice) {
        // Process this invoice before loading the next page.
    }
} while (++$page <= $result['pages']);
~~~

The API defaults to 100 records per page and accepts up to 1,000. Each page uses one request. Use [query helpers](/guide/queries) for Laravel pagination, collections and optional lookups.

## Search and read

Customers, positions, documents and incoming documents support full-text search. Use `read()` for a known ID. A missing resource raises `ResourceNotFoundException`.

~~~php
$matches = $documents->search('Example', ['limit' => 5]);

if ($matches['items'] !== []) {
    $document = $documents->read($matches['items'][0]['id']);
}
~~~

## Write data

Use API field names in the payload. Resource calls send the supplied fields directly. Keep read-only values such as IDs and timestamps out of write payloads. Optional query parameters belong in the separate argument shown in the method signature.

~~~php
use Rat\EasyBill\Enums\CustomerType;
use Rat\EasyBill\Resources\CustomerResource;

$customers = app(CustomerResource::class);
$supplier = $customers->create(
    ['company_name' => 'Example GmbH', 'last_name' => null],
    ['type' => CustomerType::SUPPLIER],
);
~~~

JSON responses become arrays. Empty success responses return `true`. [Downloads](./files) return raw bytes. See [errors](./errors) before retrying a failed operation.
