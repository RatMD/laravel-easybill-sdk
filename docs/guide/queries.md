# Query helpers

Use these methods on a resource instance. They use the same client, credentials and request limit as `list()` and `read()`. Records are associative arrays.

## Find a record

~~~php
use Rat\EasyBill\Resources\CustomerResource;

$customers = app(CustomerResource::class);
$customer = $customers->find(42);
$first = $customers->findOneBy(['company_name' => 'Example GmbH']);
~~~

`find()` returns `null` on HTTP 404. Use `read()` to throw an exception instead. Both propagate other errors. Incoming documents use string IDs. Other resources with query helpers use integer IDs.

## Choose a method

| Method | Result |
| --- | --- |
| `find($id)` | One record or `null` |
| `first(array $query = [])` | First record on the requested page or `null`. Defaults to a page size of one. |
| `findOneBy(array $query)` | Same as `first()` with explicit filters |
| `paginate(array $query = [])` | Laravel `LengthAwarePaginator` for one page |
| `all(array $query = [])` | Laravel `Collection` of all remaining records |
| `findBy(array $query)` | Same as `all()` with explicit filters |

Pass the filters listed under `list()` on the [resource page](/reference/overview). Use `search()` for full-text search where available.

## Paginate results

~~~php
$page = $customers->paginate([
    'country' => 'DE',
    'page' => request()->integer('page', 1),
    'limit' => 25,
]);

$names = $page->getCollection()->pluck('company_name');
$total = $page->total();
~~~

Pass the page explicitly when rendering Laravel pagination links. The default is page 1 with 100 records. Use `list()` for the raw easybill response.

## Collect multiple pages

~~~php
$ids = $customers->findBy(['country' => 'DE'])->pluck('id');
~~~

`all()` and `findBy()` start at the requested page and continue to the last page. The default batch size is 1,000. `limit` controls the batch size, not the total number of records. For large datasets, [process one page at a time](/guide/usage#list-and-filter).

## Local filters

Attachments, customer groups, logins, position groups, tasks, text templates and webhooks only support `page` and `limit` on the server. With additional filters, the helpers fetch every page, match fields locally and then apply pagination. Even `first()` can require multiple API requests. Unfiltered `paginate()` fetches just one page.

~~~php
use Rat\EasyBill\Resources\CustomerGroupResource;

$groups = app(CustomerGroupResource::class);
$retail = $groups->findOneBy(['name' => 'Retail']);
$matches = $groups->findBy(['name' => ['Retail', 'Wholesale']]);
~~~

All fields must match. Values are compared strictly. Use an array or a comma-separated string for alternatives. For a literal comma in a name, pass the name as a single array element.

## Availability

All top-level paginated resources support these helpers. [Contacts](/reference/resources/contacts) and [document versions](/reference/resources/document-versions) require a parent ID. [PDF templates](/reference/resources/pdf-templates) have no pagination. Use `list()` directly for these three resources.
