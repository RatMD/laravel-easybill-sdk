<?php declare(strict_types=1);

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Rat\EasyBill\Contracts\WebhookSecretResolver;
use Rat\EasyBill\Enums\WebhookEvent;
use Rat\EasyBill\Events\WebhookReceived;
use Rat\EasyBill\Events\Webhooks\DocumentPaymentAdded;
use Rat\EasyBill\Jobs\ProcessWebhook;

abstract class ReceiverTestCase extends \Rat\EasyBill\Tests\TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);
        $app['config']->set('easybill-sdk.webhook.routes', true);
        $app['config']->set('easybill-sdk.webhook.prefix', 'hooks/billing');
        $app['config']->set('easybill-sdk.webhook.secret', 'default-secret');
        $app['config']->set('easybill-sdk.webhook.accounts', ['de' => 'de-secret']);
    }
}

uses(ReceiverTestCase::class);

beforeEach(function () {
    $this->url = route('easybill-sdk.webhook.notify', [], false);
    $this->headers = [
        'X-Easybill-Secret' => 'default-secret',
        'X-Easybill-Event' => 'document.payment_add',
        'X-Easybill-Delivery' => '17654321234567',
    ];
    $this->payload = ['document_id' => 42, 'amount' => 11900, 'paid' => true];
    Event::fake([WebhookReceived::class, ...array_values(ProcessWebhook::EVENTS)]);
});

test('accepts JSON and suppresses repeated deliveries after processing', function () {
    expect($this->url)->toBe('/hooks/billing/notify');
    $this->get($this->url)->assertStatus(405);
    $this->postJson($this->url, $this->payload, $this->headers)->assertOk();
    $this->postJson($this->url, $this->payload, $this->headers)->assertOk();
    Event::assertDispatchedTimes(WebhookReceived::class, 1);
    Event::assertDispatchedTimes(DocumentPaymentAdded::class, 1);
    Event::assertDispatched(DocumentPaymentAdded::class, fn ($e) =>
        $e->payload === $this->payload && $e->delivery === '17654321234567' && $e->account === null);
    $this->headers['X-Easybill-Delivery'] = '17654321234566';
    $this->postJson($this->url, $this->payload, $this->headers)->assertOk();
    Event::assertDispatchedTimes(DocumentPaymentAdded::class, 2);
});

test('rejects missing and invalid credentials and unknown accounts', function () {
    $this->postJson($this->url, $this->payload)->assertForbidden();
    $this->postJson($this->url . '/de', $this->payload, $this->headers)->assertForbidden();
    $this->postJson($this->url . '/xx', $this->payload, $this->headers)->assertForbidden();
    config(['easybill-sdk.webhook.secret' => null]);
    $this->postJson($this->url, $this->payload, $this->headers)->assertForbidden();
    Event::assertNotDispatched(WebhookReceived::class);
});

test('keeps form data separate from query parameters and scopes duplicates to the account', function () {
    $this->headers['Content-Type'] = 'application/x-www-form-urlencoded';
    $this->post($this->url, ['id' => '42'], $this->headers)->assertOk();
    $this->headers['X-Easybill-Secret'] = 'de-secret';
    $this->post($this->url . '/de?other=1', ['id' => '42'], $this->headers)->assertOk();
    Event::assertDispatchedTimes(WebhookReceived::class, 2);
    Event::assertDispatched(WebhookReceived::class, fn ($e) => $e->account === 'de' && $e->payload === ['id' => '42']);
});

test('accepts unknown events through a resolver and the generic event', function () {
    config(['easybill-sdk.webhook.resolver' => WebhookSecretResolver::class]);
    app()->instance(WebhookSecretResolver::class, new class implements WebhookSecretResolver {
        public function resolve(?string $account): ?string
        {
            return $account === 'tenant' ? 'tenant-key' : null;
        }
    });
    $this->headers['X-Easybill-Event'] = 'future.update';
    $this->postJson($this->url, $this->payload, $this->headers)->assertForbidden();
    $this->headers['X-Easybill-Secret'] = 'tenant-key';
    $this->postJson($this->url . '/tenant', $this->payload, $this->headers)->assertOk();
    Event::assertDispatched(WebhookReceived::class, fn ($e) => $e->event === 'future.update');
    Event::assertNotDispatched(DocumentPaymentAdded::class);
});

test('rejects invalid metadata, malformed JSON and unsupported content', function () {
    foreach (['X-Easybill-Event', 'X-Easybill-Delivery'] as $name) {
        $this->postJson($this->url, $this->payload, [$name => ''] + $this->headers)->assertStatus(400);
    }
    $this->withHeaders($this->headers);
    $this->call('POST', $this->url, [], [], [], $this->transformHeadersToServerVars(
        $this->headers + ['Content-Type' => 'application/json']
    ), '{')->assertStatus(400);
    $this->post($this->url, [], ['Content-Type' => 'text/plain'])->assertStatus(415);
    Event::assertNotDispatched(WebhookReceived::class);
});

test('queues only the authenticated message', function () {
    Queue::fake();
    config(['easybill-sdk.webhook.queue.enabled' => true, 'easybill-sdk.webhook.queue.name' => 'billing']);
    $this->postJson($this->url, $this->payload, $this->headers)->assertOk();
    Event::assertNotDispatched(WebhookReceived::class);
    Queue::assertPushedOn('billing', ProcessWebhook::class, fn ($job) =>
        $job->webhook->payload === $this->payload && !str_contains(serialize($job), 'default-secret'));
});

test('allows another attempt after a listener fails', function () {
    Event::fake()->except([DocumentPaymentAdded::class]);
    $attempts = 0;
    Event::listen(DocumentPaymentAdded::class, function () use (&$attempts) {
        if (++$attempts === 1) {
            throw new RuntimeException('Listener failed');
        }
    });
    $this->postJson($this->url, $this->payload, $this->headers)->assertStatus(500);
    $this->postJson($this->url, $this->payload, $this->headers)->assertOk();
    expect($attempts)->toBe(2);
});

test('dispatches every supported event', function () {
    foreach (WebhookEvent::cases() as $case) {
        expect(ProcessWebhook::EVENTS)->toHaveKey($case->value);
    }
    foreach (ProcessWebhook::EVENTS as $event => $class) {
        $this->headers['X-Easybill-Event'] = $event;
        $this->postJson($this->url, $this->payload, $this->headers)->assertOk();
        Event::assertDispatched($class, fn ($e) => $e->event === $event);
    }
});
