# Receive webhooks

The SDK can receive easybill notifications and dispatch Laravel events. Enabling the receiver and registering a subscription are separate steps. No subscription is created automatically.

## Enable the route

Set a dedicated random secret in the application environment. Use the same secret when you register the webhook in easybill. Keep it separate from the REST API key.

~~~dotenv
EASYBILL_WEBHOOK_ROUTES=true
EASYBILL_WEBHOOK_PREFIX=easybill
EASYBILL_WEBHOOK_SECRET=replace-with-a-random-secret
~~~

Refresh cached configuration and routes after changes. Verify the route with `php artisan route:list --name=easybill-sdk.webhook.notify`.

<ResourcePath method="POST">/easybill/notify/{account?}</ResourcePath>

Use the public HTTPS address of your application. The route has no session or CSRF dependency. The SDK checks `X-Easybill-Secret` before accepting the body. The route is disabled by default.

## Register a subscription

In easybill, configure the endpoint, secret and events and activate the webhook. Alternatively, create it once with the [webhook resource](/reference/resources/webhooks). This call changes the connected account.

~~~php
use Rat\EasyBill\Enums\WebhookContentType;
use Rat\EasyBill\Enums\WebhookEvent;
use Rat\EasyBill\Resources\WebhookResource;

$hook = app(WebhookResource::class)->create([
    'url' => route('easybill-sdk.webhook.notify'),
    'content_type' => WebhookContentType::JSON,
    'secret' => config('easybill-sdk.webhook.secret'),
    'description' => 'Invoice updates',
    'events' => [WebhookEvent::DOCUMENT_PAYMENT_ADD],
    'is_active' => true,
]);
~~~

Store `$hook['id']` and update that subscription when settings change. Verify the generated URL uses HTTPS and the intended public host.

## Listen for payments

Register a listener in your application's service provider or use Laravel listener discovery.

~~~php
use Illuminate\Support\Facades\Event;
use Rat\EasyBill\Events\Webhooks\DocumentPaymentAdded;

Event::listen(DocumentPaymentAdded::class, function (DocumentPaymentAdded $event) {
    $documentId = $event->payload['document_id'];
    $account = $event->account;

    // Schedule a refresh of this document in the matching account.
});
~~~

The SDK first dispatches `Rat\EasyBill\Events\WebhookReceived` for every accepted message, including unknown event names. Known events also dispatch a specific class. Subscribe to one or the other for each action to avoid doing the work twice.

| Property | Meaning |
| --- | --- |
| `event` | Original name from `X-Easybill-Event` |
| `delivery` | Timestamp from `X-Easybill-Delivery`, preserved as a string |
| `account` | Account alias from the URL, or null for the default endpoint |
| `payload` | JSON decoded as an array, or form fields without URL query parameters |

Delivery order is not guaranteed. Use the timestamp to detect stale updates or fetch the latest state from the correct account. The receiver does not select a REST client. Avoid logging customer data or request headers.

## Separate accounts

Publish `config/easybill-sdk.php` with `php artisan vendor:publish --tag=easybill-sdk-config`. If you already published it, merge the new `webhook` settings into your copy.

Inside `webhook.accounts` map each alias to its own secret.

~~~php
'accounts' => [
    'shop-de' => env('EASYBILL_WEBHOOK_SECRET_DE'),
    'shop-at' => env('EASYBILL_WEBHOOK_SECRET_AT'),
],
~~~

Generate the URL with `route('easybill-sdk.webhook.notify', ['account' => 'shop-de'])`. Register the corresponding secret for that URL. Named accounts never fall back to the default secret.

For dynamic tenants, set `webhook.resolver` to a class implementing `Rat\EasyBill\Contracts\WebhookSecretResolver`. Its `resolve(?string $account): ?string` method replaces both the default secret and account map. Return null for unknown accounts. Use `webhook.middleware` for additional route middleware.

## Queue and duplicate handling

By default listeners run synchronously. To process incoming messages in an encrypted Laravel job, configure an asynchronous queue and run a worker.

~~~dotenv
EASYBILL_WEBHOOK_QUEUE_ENABLED=true
EASYBILL_WEBHOOK_QUEUE_CONNECTION=redis
EASYBILL_WEBHOOK_QUEUE=billing
EASYBILL_WEBHOOK_DEDUPLICATE_SECONDS=86400
~~~

~~~sh
php artisan queue:work redis --queue=billing
~~~

With asynchronous processing, HTTP 200 confirms queue submission. Monitor failed jobs and retry them in Laravel. The job carries the event fields above, excluding the authentication header.

The receiver uses a cache lock and remembers successful dispatches for 24 hours by default. Identical account, event, timestamp and payload values share a key. A changed timestamp or payload creates a new key. Use a shared lock-capable cache across workers. Set the duration to 0 to disable this check. Make listeners idempotent because retries or partial failures can repeat work.

## Response codes

| HTTP | Meaning |
| --- | --- |
| 200 | Processed, already handled or accepted by the queue |
| 400 | Missing or invalid event, delivery timestamp or body |
| 403 | Unknown account, missing secret or failed comparison |
| 415 | Expected `application/json` or `application/x-www-form-urlencoded` |

An unhandled queue submission or synchronous listener failure propagates to Laravel. Only HTTP 200 signals success to easybill.

## Event reference

The classes below use `Rat\EasyBill\Events\Webhooks`. The [subscription enum](/reference/enums#webhookevent) covers the REST schema. The receiver also recognizes events listed in the [easybill examples](https://support.easybill.de/hc/de/articles/360017082920-WebHooks-Beispiele). Check the [setup guide](https://support.easybill.de/hc/de/articles/360008070120-WebHooks-anlegen) for the sender's requirements.

| easybill event | Laravel event |
| --- | --- |
| `contact.create` | `ContactCreated` |
| `contact.delete` | `ContactDeleted` |
| `contact.update` | `ContactUpdated` |
| `customer.create` | `CustomerCreated` |
| `customer.delete` | `CustomerDeleted` |
| `customer.update` | `CustomerUpdated` |
| `document.completed` | `DocumentCompleted` |
| `document.create` | `DocumentCreated` |
| `document.deleted` | `DocumentDeleted` |
| `document.payment_add` | `DocumentPaymentAdded` |
| `document.payment_delete` | `DocumentPaymentDeleted` |
| `document.update` | `DocumentUpdated` |
| `position.create` | `PositionCreated` |
| `position.delete` | `PositionDeleted` |
| `position.update` | `PositionUpdated` |
| `postbox.create` | `PostBoxCreated` |
| `postbox.delete` | `PostBoxDeleted` |
| `postbox.fail` | `PostBoxFailed` |
| `postbox.sent` | `PostBoxSent` |
| `postbox.update` | `PostBoxUpdated` |
| `project.create` | `ProjectCreated` |
| `project.delete` | `ProjectDeleted` |
| `project.update` | `ProjectUpdated` |
| `sepa-payment.create` | `SepaPaymentCreated` |
| `sepa-payment.delete` | `SepaPaymentDeleted` |
| `sepa-payment.exported` | `SepaPaymentExported` |
| `sepa-payment.update` | `SepaPaymentUpdated` |
| `task.create` | `TaskCreated` |
| `task.delete` | `TaskDeleted` |
| `task.update` | `TaskUpdated` |
