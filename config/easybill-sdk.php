<?php declare(strict_types=1);

return [
    /*
     |--------------------------------------------------------------------------
     | easybill API Key / Credentials
     |--------------------------------------------------------------------------
     |
     | Your easybill API credentials. You can either provide a single API key,
     | used as Bearer Token, or your E-Mail address and API key as array, using
     | an base64-encoded BASIC authentication token.
     |
     | Visit https://www.easybill.de/api for more details.
     |
     */
    'api_key' => env('EASYBILL_API_KEY', null) ?: null,

    /*
     |--------------------------------------------------------------------------
     | easybill API Base URL
     |--------------------------------------------------------------------------
     |
     | The base URL used for all API requests. You probably don't need to change
     | them.
     |
     | Visit https://www.easybill.de/api for more details.
     |
     */
    'base_url' => env('EASYBILL_BASE_URL', 'https://api.easybill.de/rest/v1'),

    /*
     |--------------------------------------------------------------------------
     | easybill Response locale
     |--------------------------------------------------------------------------
     |
     | Defines the locale used for responses via the "Accept-Language" header.
     | easybill does not provide an official list of supported locales. However,
     | common values like "en" (English) and "de" (German) are known to work.
     |
     */
    'locale' => env('EASYBILL_LOCALE', env('APP_LOCALE', 'en')),

    /*
     |--------------------------------------------------------------------------
     | easybill Request Rate Limit
     |--------------------------------------------------------------------------
     |
     | Defines the maximum number of API requests per minute your application
     | is allowed to perform. easybill enforces rate limits depending on your
     | plan: "PLUS" has 10 requests / min, "BUSINESS" 60 requests / min.
     |
     | Visit https://www.easybill.de/api for more details.
     |
     */
    'request_limit' => (int) env('EASYBILL_LIMIT', 10),

    /*
     |--------------------------------------------------------------------------
     | easybill Request Timeout
     |--------------------------------------------------------------------------
     |
     | Maximum time in seconds for the entire API request, including connection
     | setup and response transfer.
     |
     */
    'timeout' => (float) env('EASYBILL_TIMEOUT', 30),

    /*
     |--------------------------------------------------------------------------
     | easybill Connection Timeout
     |--------------------------------------------------------------------------
     |
     | Maximum time in seconds to establish a connection to the easybill API.
     | This time counts toward the overall request timeout.
     |
     */
    'connect_timeout' => (float) env('EASYBILL_CONNECT_TIMEOUT', 5),

    /*
     | Incoming easybill webhooks
     |
     | Enable the named POST route easybill-sdk.webhook.notify at
     | /{prefix}/notify/{account?}. Register its HTTPS URL separately in
     | easybill. Refresh the route cache after changing route settings.
     | Middleware runs in addition to the built-in secret check.
     */
    'webhook' => [
        'routes' => env('EASYBILL_WEBHOOK_ROUTES', false),
        'prefix' => env('EASYBILL_WEBHOOK_PREFIX', 'easybill'),
        'middleware' => [],

        // Match X-Easybill-Secret. Use a dedicated secret, never the API key.
        // Named accounts require their own secret and never use the default.
        // An optional WebhookSecretResolver implementation replaces this map.
        'secret' => env('EASYBILL_WEBHOOK_SECRET'),
        'accounts' => [
            // 'shop-de' => env('EASYBILL_WEBHOOK_SECRET_DE'),
        ],
        'resolver' => null,

        // Seconds to remember successful deliveries per account, event,
        // delivery timestamp and payload. Use shared cache or 0 to disable.
        'deduplicate_seconds' => (int) env('EASYBILL_WEBHOOK_DEDUPLICATE_SECONDS', 86400),

        // With an asynchronous connection, HTTP 200 confirms enqueueing.
        // Run a worker for this queue. Null uses Laravel's default connection.
        'queue' => [
            'enabled' => env('EASYBILL_WEBHOOK_QUEUE_ENABLED', false),
            'connection' => env('EASYBILL_WEBHOOK_QUEUE_CONNECTION'),
            'name' => env('EASYBILL_WEBHOOK_QUEUE', 'default'),
        ],
    ],
];
