<?php declare(strict_types=1);

namespace Rat\EasyBill;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Illuminate\Cache\RateLimiter;
use Rat\EasyBill\Exceptions\RateLimitException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Rat\EasyBill\Events\ClientRequest;
use Rat\EasyBill\Events\ClientResponse;
use Rat\EasyBill\Exceptions\DumpException;
use Rat\EasyBill\Exceptions\RequestException;

class Client
{
    /**
     * Bearer token or email and API key pair.
     * @var string|array
     */
    private string|array $apiKey;

    /**
     * Base URL of the easybill REST API.
     * @var string
     */
    private string $baseUrl;

    /**
     * Language sent in the Accept-Language header.
     * @var string
     */
    private string $locale;

    /**
     * Lazily initialized Guzzle client.
     * @var null|GuzzleClient
     */
    private ?GuzzleClient $client = null;

    /**
     * Whether to stop before transport and capture the prepared request.
     * @internal
     * @var bool
     */
    private bool $throw = false;

    /**
     * Initialize a new instance of the Client class.
     * @param null|string|array $apiKey
     * @param null|string $baseUrl
     * @param null|string $locale
     * @param null|\Closure $handler
     * @param null|int $requestLimit
     * @return void
     * @throws \InvalidArgumentException
     */
    public function __construct(
        null|string|array $apiKey = null,
        null|string $baseUrl = null,
        null|string $locale = null,
        private ?\Closure $handler = null,
        private readonly ?int $requestLimit = null,
    ) {
        if ($requestLimit !== null && $requestLimit < 0) {
            throw new \InvalidArgumentException('The request limit must be zero or greater.');
        }
        $this->apiKey = $apiKey ?? config('easybill-sdk.api_key') ?? '';
        $this->baseUrl = $baseUrl ?? config('easybill-sdk.base_url');
        $this->locale = $locale ?? config('easybill-sdk.locale');
    }

    /**
     * Build the Bearer or Basic authorization header from the configured credentials.
     * @return string
     * @throws \InvalidArgumentException
     */
    protected function resolveAuthorizationHeader(): string
    {
        if (is_string($this->apiKey) && $this->apiKey !== '') {
            return "Bearer {$this->apiKey}";
        }

        if (is_array($this->apiKey) && count($this->apiKey) === 2 && is_string($this->apiKey[0] ?? null)
            && is_string($this->apiKey[1] ?? null) && $this->apiKey[0] !== '' && $this->apiKey[1] !== '') {
            return 'Basic ' . base64_encode($this->apiKey[0] . ':' . $this->apiKey[1]);
        }

        throw new \InvalidArgumentException('No valid easybill API credentials configured.');
    }

    /**
     * Capture a request for inspection or enforce the rate limit before sending it.
     * @param RequestInterface $request
     * @param array $options
     * @return void
     * @throws DumpException
     * @throws RateLimitException
     */
    protected function before(RequestInterface $request, array $options)
    {
        if ($this->throw) {
            throw new DumpException([
                'method'    => $request->getMethod(),
                'protocol'  => $request->getProtocolVersion(),
                'uri'       => $request->getUri(),
                'headers'   => $request->withoutHeader('Authorization')->getHeaders(),
                'body'      => $request->getBody(),
                'target'    => $request->getRequestTarget(),
                'options'   => array_intersect_key($options, array_flip(['timeout', 'connect_timeout']))
            ]);
        }
        $limit = $this->requestLimit ?? (int) config('easybill-sdk.request_limit', 10);
        if ($limit > 0) {
            $limiter = app(RateLimiter::class);
            $key = 'easybill:' . hash('sha256', is_array($this->apiKey) ? $this->apiKey[1] : $this->apiKey);
            if ($limiter->hit($key, 60) > $limit) {
                throw new RateLimitException($limiter->availableIn($key));
            }
        }
        event(new ClientRequest($request->withoutHeader('Authorization'), []));
    }

    /**
     * Dispatch a response event with the request authorization header removed.
     * @param RequestInterface $request
     * @param array $options
     * @param ResponseInterface $response
     * @return void
     */
    protected function after(RequestInterface $request, array $options, ResponseInterface $response)
    {
        event(new ClientResponse($request->withoutHeader('Authorization'), [], $response));
    }

    /**
     * Get the Guzzle HTTP client configured with authentication headers.
     * @return GuzzleClient
     */
    public function getClient(): GuzzleClient
    {
        if ($this->client instanceof GuzzleClient) {
            return $this->client;
        }

        // Middleware Stack
        $stack = HandlerStack::create($this->handler);
        $stack->push(Middleware::tap(
            fn ($request, $options) => $this->before($request, $options),
            fn ($request, $options, $promise) => $promise->then(
                fn ($response) => $this->after($request, $options, $response)
            ),
        ));

        // GuzzleClient
        return $this->client = new GuzzleClient([
            'base_uri'  => rtrim($this->baseUrl, '/') . '/',
            'handler'   => $stack,
            'headers'   => [
                'Accept'            => 'application/json',
                'Accept-Charset'    => 'utf-8',
                'Accept-Language'   => $this->locale,
                'Authorization'     => $this->resolveAuthorizationHeader(),
            ],
            'timeout' => (float) config('easybill-sdk.timeout', 30),
            'connect_timeout' => (float) config('easybill-sdk.connect_timeout', 5),
            'allow_redirects' => false,
            'http_errors' => false,
        ]);
    }

    /**
     * Preview the prepared request without sending it to easybill.
     * @param Request $request
     * @return array
     */
    public function inspect(Request $request): array
    {
        try {
            $this->throw = true;
            $this->execute($request);
            return [];
        } catch (DumpException $exc) { // @phpstan-ignore catch.neverThrown (Guzzle invokes before() during inspection.)
            return $exc->getDetails();
        } finally {
            $this->throw = false;
        }
    }

    /**
     * Send a request and return its decoded response or raw file contents.
     * @param Request $request
     * @return mixed
     * @throws RequestException
     */
    public function execute(Request $request)
    {
        try {
            $client = $this->getClient();
            $response = $client->request(
                $request->method->value,
                $request->path,
                $request->options
            );
            return $this->parseResponse($response, $request->binary);
        } catch (GuzzleException $exc) {
            throw new RequestException('easybill transport failed.', previous: $exc);
        }
    }

    /**
     * Decode JSON, preserve binary data and map HTTP errors to SDK exceptions.
     * @param ResponseInterface $response
     * @param bool $binary
     * @return mixed
     * @throws RequestException
     */
    protected function parseResponse(ResponseInterface $response, bool $binary = false): mixed
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        $contentType = $response->getHeaderLine('Content-Type');

        if ($status >= 300) {
            throw RequestException::fromResponse($response);
        }

        if ($binary) {
            return $body;
        }
        if ($status === 204 || trim($body) === '') {
            return true;
        }

        if (preg_match('~[/+]json(?:;|$)~i', $contentType)) {
            $decoded = json_decode($body, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new RequestException('easybill returned invalid JSON: ' . json_last_error_msg());
            }
            return $decoded;
        }

        return $body;
    }
}
