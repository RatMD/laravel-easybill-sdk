<?php declare(strict_types=1);

namespace Rat\EasyBill\Exceptions;

use RuntimeException;
use Throwable;

class SDKException extends RuntimeException
{
    /**
     * Additional diagnostic data for the failure.
     * @var array
     */
    protected array $context = [];

    /**
     * Store the error message, diagnostic context and previous exception.
     * @param string $message
     * @param int $code
     * @param array $context
     * @param null|Throwable $previous
     * @return void
     */
    public function __construct(
        string $message = '',
        int $code = 0,
        array $context = [],
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
        $this->context = $context;
    }

    /**
     * Return the diagnostic context attached to this exception.
     * @return array
     */
    public function context(): array
    {
        return $this->context;
    }
}
