# Configuration

The service provider loads `config/easybill-sdk.php`. Configure the application environment before resolving a resource or client.

## Environment variables

| Variable | Default | Purpose |
| --- | --- | --- |
| `EASYBILL_API_KEY` | Empty | Bearer token for the account |
| `EASYBILL_BASE_URL` | `https://api.easybill.de/rest/v1` | REST API root |
| `EASYBILL_LOCALE` | `APP_LOCALE` or `en` | Accept-Language header |
| `EASYBILL_LIMIT` | `10` | Local requests per minute and API key |
| `EASYBILL_TIMEOUT` | `30` | Total request timeout in seconds |
| `EASYBILL_CONNECT_TIMEOUT` | `5` | Connection timeout in seconds |

## Webhook receiver

The optional [webhook receiver](./webhooks) uses a separate secret. Set `EASYBILL_WEBHOOK_ROUTES=true` and configure `EASYBILL_WEBHOOK_SECRET` to enable the default endpoint.

## Basic authentication

A string API key selects Bearer authentication. For Basic authentication, publish the configuration and replace its `api_key` entry with an email and API key pair.

~~~php
'api_key' => [env('EASYBILL_EMAIL'), env('EASYBILL_API_KEY')],
~~~

`EASYBILL_EMAIL` is only read after this change. Use the email address associated with the API key.

## Separate accounts

Pass a dedicated client to the resource to select an account for a single operation. Only use a trusted base URL because the client sends credentials to that host.

~~~php
use Rat\EasyBill\Client;
use Rat\EasyBill\Resources\DocumentResource;

$client = new Client(apiKey: $accountKey, locale: 'de', requestLimit: 60);
$documents = new DocumentResource($client);
$page = $documents->list(['limit' => 10]);
~~~

`requestLimit: 60` allows up to 60 requests per minute for this client. The `limit` in `list()` controls the page size, here 10 documents.

Omit `requestLimit` or pass `null` to use `EASYBILL_LIMIT`. Use `0` to disable local counting for this client. Clients using the same API key share a [request counter](./errors#rate-limits), so use the same limit for that key.
