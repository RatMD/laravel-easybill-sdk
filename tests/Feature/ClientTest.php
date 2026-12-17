<?php declare(strict_types=1);

use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Event;
use Rat\EasyBill\Client;
use Rat\EasyBill\Enums\HTTPMethod;
use Rat\EasyBill\Events\ClientRequest;
use Rat\EasyBill\Events\ClientResponse;
use Rat\EasyBill\Exceptions\AuthenticationException;
use Rat\EasyBill\Exceptions\RateLimitException;
use Rat\EasyBill\Exceptions\RequestException;
use Rat\EasyBill\Exceptions\ResourceNotFoundException;
use Rat\EasyBill\Exceptions\ServerException;
use Rat\EasyBill\Exceptions\ValidationException;
use Rat\EasyBill\Request;
use Rat\EasyBill\Resources\CustomerResource;

test('maps error responses without retrying writes', function (int $status, string $class) {
    $this->respond(['message' => 'Failure', 'errors' => ['number' => ['invalid']]], $status);
    try {
        app(CustomerResource::class)->create(['last_name' => 'Doe']);
        $this->fail('Expected an exception');
    } catch (RequestException $e) {
        expect($e::class)->toBe($class)->and($e->getCode())->toBe($status);
        if ($e instanceof ValidationException) {
            expect($e->errors())->toBe(['number' => ['invalid']]);
        }
    }
})->with([
    [400, ValidationException::class],
    [401, AuthenticationException::class],
    [403, AuthenticationException::class],
    [404, ResourceNotFoundException::class],
    [406, RequestException::class],
    [422, ValidationException::class],
    [429, RateLimitException::class],
    [500, ServerException::class],
    [503, ServerException::class],
]);

test('applies the local rate limit and exposes server retry delay', function () {
    config(['easybill-sdk.request_limit' => 1]);
    $this->http->append(new Response(429, ['Retry-After' => '17']));
    $this->respond([]);
    try {
        app(CustomerResource::class)->list();
        $this->fail('Expected HTTP 429');
    } catch (RateLimitException $e) {
        expect($e->retryAfter)->toBe(17);
    }
    expect(fn () => app(CustomerResource::class)->list())->toThrow(RateLimitException::class)
        ->and($this->http->count())->toBe(1);
});

test('uses independent client limits and shares counters per API key', function () {
    config(['easybill-sdk.request_limit' => 1]);
    $handler = Closure::fromCallable($this->http);
    $standard = new CustomerResource(new Client('first', handler: $handler));
    $higher = new CustomerResource(new Client('second', handler: $handler, requestLimit: 2));
    $sameKey = new CustomerResource(new Client(['user@example.org', 'second'], handler: $handler, requestLimit: 2));

    foreach ([$standard, $higher, $higher] as $resource) {
        $this->respond(['items' => []]);
        expect($resource->list())->toBe(['items' => []]);
    }

    expect(fn () => $standard->list())->toThrow(RateLimitException::class)
        ->and(fn () => $sameKey->list())->toThrow(RateLimitException::class)
        ->and(config('easybill-sdk.request_limit'))->toBe(1);
});

test('can disable local counting for one client and rejects negative limits', function () {
    config(['easybill-sdk.request_limit' => 1]);
    $client = new Client(handler: Closure::fromCallable($this->http), requestLimit: 0);
    $resource = new CustomerResource($client);
    $this->respond([]);
    $this->respond([]);
    $resource->list();
    $resource->list();
    expect($this->http->count())->toBe(0)
        ->and(fn () => new Client(requestLimit: -1))->toThrow(InvalidArgumentException::class);
});

test('rejects invalid JSON and missing credentials', function () {
    $this->http->append(new Response(200, ['Content-Type' => 'application/json'], '{'));
    expect(fn () => app(CustomerResource::class)->list())->toThrow(RequestException::class);
    config(['easybill-sdk.api_key' => null]);
    expect(fn () => (new Client())->getClient())->toThrow(InvalidArgumentException::class);
});

test('keeps credentials out of inspection and events and forwards custom headers', function () {
    Event::fake([ClientRequest::class, ClientResponse::class]);
    $client = new Client(['user@example.org', 'private'], handler: Closure::fromCallable($this->http));
    $request = new Request(HTTPMethod::GET, '/customers', headers: ['X-Easybill-Escape' => 'true']);
    $this->respond(['items' => []]);
    $token = base64_encode('user@example.org:private');
    expect(json_encode($client->inspect($request)))->not->toContain($token)
        ->and($this->http->count())->toBe(1);
    $client->execute($request);
    expect($this->http->getLastRequest()->getHeaderLine('Authorization'))->toBe('Basic ' . $token)
        ->and($this->http->getLastRequest()->getHeaderLine('X-Easybill-Escape'))->toBe('true')
        ->and($this->http->getLastOptions()['timeout'])->toBe(30.0);
    foreach ([ClientRequest::class, ClientResponse::class] as $event) {
        Event::assertDispatched($event, fn ($e) => !$e->request->hasHeader('Authorization'));
    }
});
