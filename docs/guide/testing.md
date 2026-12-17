# Offline testing

The SDK tests use Guzzle’s `MockHandler`. Responses come from a local queue, so no easybill account or API key is required.

## Run the suite

Run these commands from the SDK checkout. The development tools require PHP 8.3 or later.

~~~sh
composer install
composer test
composer analyse
~~~

The suite checks HTTP methods, paths, request bodies, response handling and enum values. It cannot verify server-side business rules or account permissions.

## Mock a resource

Inject the handler before making a call. The reserved `.invalid` hostname provides an extra safeguard.

~~~php
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Rat\EasyBill\Client;
use Rat\EasyBill\Resources\CustomerResource;

$queue = new MockHandler([
    new Response(200, ['Content-Type' => 'application/json'], '{"id":42}'),
]);

$client = new Client(
    apiKey: 'offline',
    baseUrl: 'https://easybill.invalid/rest/v1',
    handler: \Closure::fromCallable($queue),
);

$record = (new CustomerResource($client))->read(42);
assert($record['id'] === 42);
assert($queue->getLastRequest()->getUri()->getPath() === '/rest/v1/customers/42');
~~~

## Test container-resolved resources

Bind the mock client in your Laravel test before resolving resources. Queue a response for each expected call. An empty queue fails the test.

~~~php
config(['easybill-sdk.request_limit' => 0]);
app()->instance(Client::class, $client);
~~~

Create a fresh queue for each test. The SDK uses Guzzle directly, so Laravel’s `Http::fake()` alone does not intercept its requests.
