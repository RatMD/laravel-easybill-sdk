<?php declare(strict_types=1);

namespace Rat\EasyBill\Events;

use Psr\Http\Message\RequestInterface;

class ClientRequest
{
    /**
     * Create a new event instance.
     * @param RequestInterface $request
     * @param array $options
     * @return void
     */
    public function __construct(
        public readonly RequestInterface $request,
        public readonly array $options
    ) { }
}
