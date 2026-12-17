# Client and events

Use `Rat\EasyBill\Client` for custom headers or to inspect a request before sending it. The [resource classes](./overview) handle paths and response types for standard operations.

## Inspect a request

~~~php
use Rat\EasyBill\Client;
use Rat\EasyBill\Enums\HTTPMethod;
use Rat\EasyBill\Request;

$client = app(Client::class);
$request = new Request(
    method: HTTPMethod::GET,
    path: 'customers',
    query: ['company_name' => 'Example\, GmbH'],
    headers: ['X-Easybill-Escape' => 'true'],
);

$details = $client->inspect($request);
~~~

`inspect()` prepares the request without dispatching it. Use a relative path under the configured REST root. The example escapes a literal comma in a query value.

## Execute

~~~php
$page = $client->execute($request);
~~~

Use `body` for a JSON payload, `query` for URL parameters and `headers` for custom headers. Set `binary: true` for raw downloads. HTTP errors raise [SDK exceptions](/guide/errors).

## Laravel events

| Event | When | Available data |
| --- | --- | --- |
| `Rat\EasyBill\Events\ClientRequest` | Before transport | PSR-7 request |
| `Rat\EasyBill\Events\ClientResponse` | When a response arrives | PSR-7 request and response |

~~~php
use Illuminate\Support\Facades\Event;
use Rat\EasyBill\Events\ClientResponse;

Event::listen(ClientResponse::class, function (ClientResponse $event) {
    logger()->debug('easybill response', [
        'method' => $event->request->getMethod(),
        'status' => $event->response->getStatusCode(),
    ]);
});
~~~

The SDK removes the Authorization header from events and inspection output. Query strings and bodies can contain personal data, financial details or webhook secrets. Log only the fields you need.
