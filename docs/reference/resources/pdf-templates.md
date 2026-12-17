---
description: "Find layouts available for a particular document type. This resource only lists templates."
---

# PDF templates

~~~php
use Rat\EasyBill\Resources\PDFTemplateResource;

$api = app(PDFTemplateResource::class);
~~~

## list()

<ResourcePath method="GET">/pdf-templates</ResourcePath>

Pass an array of document types to narrow the results. This list has no page or limit parameter.

`list(array $query = []): array`

Optional query parameters are `type`.

HTTP 200 returns an associative array.

~~~php
$page = $api->list(['type' => ['INVOICE', 'OFFER']]);
~~~

See [easybill Swagger](https://www.easybill.de/api/) for field definitions and [error handling](/guide/errors) for exceptions.
