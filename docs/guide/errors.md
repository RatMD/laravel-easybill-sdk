# Errors and rate limits

Catch specific exceptions before `Rat\EasyBill\Exceptions\RequestException`. Read the HTTP status with `getCode()` when a server response is available.

| Status | Exception | Handling |
| --- | --- | --- |
| 400, 422 | `ValidationException` | Inspect `errors()` and correct the payload. |
| 401, 403 | `AuthenticationException` | Check account access and credentials. |
| 404 | `ResourceNotFoundException` | Verify the ID and parent resource. |
| 429 | `RateLimitException` | Check `retryAfter` before rescheduling. |
| 5xx | `ServerException` | Check the result of earlier writes before retrying. |
| Other failures | `RequestException` | Inspect the message and previous exception. |

Missing credentials raise `InvalidArgumentException`.

## Rate limits

The default is 10 requests per minute. Set `EASYBILL_LIMIT` for the application or override it with [`requestLimit` on a client](./configuration#separate-accounts). A value of `0` disables local counting. The API still enforces its own limit.

The SDK uses Laravel’s cache to count requests per key. Share the cache between workers. A local rejection and a server 429 both raise `RateLimitException`. The delay is in seconds and can be null.

~~~php
use Rat\EasyBill\Exceptions\RateLimitException;
use Rat\EasyBill\Resources\CustomerResource;

// Inside a queued job that uses Laravel's InteractsWithQueue trait.
try {
    $page = app(CustomerResource::class)->list();
} catch (RateLimitException $error) {
    $this->release($error->retryAfter ?? 60);
    return;
}
~~~

The client does not retry automatically. A timed-out write may already have succeeded. Look up the result before creating another record or sending a second message.
