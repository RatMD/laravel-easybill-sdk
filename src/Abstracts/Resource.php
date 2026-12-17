<?php declare(strict_types=1);

namespace Rat\EasyBill\Abstracts;

use Rat\EasyBill\Client;
use Rat\EasyBill\Enums\HTTPMethod;
use Rat\EasyBill\Request;

abstract class Resource
{
    /**
     * Base path relative to the easybill REST API root.
     * @var string
     */
    protected string $endpoint;

    /**
     * Bind the HTTP client used for resource requests.
     * @param Client $client
     * @return void
     */
    public function __construct(protected Client $client) {}

    /**
     * Return the base path for this resource.
     * @return string
     */
    public function endpoint(): string
    {
        return $this->endpoint;
    }

    /**
     * Append a relative path to the resource endpoint.
     * @param string $path
     * @return string
     */
    public function path(string $path = ''): string
    {
        return rtrim($this->endpoint . '/' . trim($path, '/'), '/');
    }

    /**
     * Build and execute a request relative to this resource.
     * @param HTTPMethod $method
     * @param string $path
     * @param array $body
     * @param array $query
     * @param array $headers
     * @param array $options
     * @param bool $binary
     * @return mixed
     */
    protected function call(
        HTTPMethod $method,
        string $path = '',
        array $body = [],
        array $query = [],
        array $headers = [],
        array $options = [],
        bool $binary = false,
    ): mixed {
        return $this->client->execute(new Request(
            $method, $this->path($path), $body, $query, $headers, $options, $binary
        ));
    }
}
