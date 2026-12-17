<?php declare(strict_types=1);

namespace Rat\EasyBill\Events;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class ClientResponse
{
    /**
     * Create a new event instance.
     * @param RequestInterface $request
     * @param array $options
     * @param ResponseInterface $response
     * @return void
     */
    public function __construct(
        public readonly RequestInterface $request,
        public readonly array $options,
        public readonly ResponseInterface $response
    ) { }
}
