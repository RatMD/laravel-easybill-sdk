<?php declare(strict_types=1);

namespace Rat\EasyBill\Exceptions;

final class RateLimitException extends RequestException
{
    /**
     * Record the delay in seconds before another request can be attempted.
     * @param null|int $retryAfter
     * @return void
     */
    public function __construct(public readonly ?int $retryAfter = null)
    {
        parent::__construct('easybill request limit exceeded.', 429, ['retry_after' => $retryAfter]);
    }
}
