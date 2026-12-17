<?php declare(strict_types=1);

namespace Rat\EasyBill\Exceptions;

use Throwable;

final class ValidationException extends RequestException
{
    /**
     * Validation messages grouped by field.
     * @var array
     */
    protected array $errors = [];

    /**
     * Attach field validation errors to the request failure.
     * @param string $message
     * @param int $code
     * @param array $errors
     * @param array $context
     * @param null|Throwable $previous
     * @return void
     */
    public function __construct(
        string $message = 'The request data was invalid.',
        int $code = 422,
        array $errors = [],
        array $context = [],
        ?\Throwable $previous = null
    ) {
        parent::__construct(
            $message,
            $code,
            array_merge($context, ['errors' => $errors]),
            $previous
        );

        $this->errors = $errors;
    }

    /**
     * Return the validation errors grouped by field.
     * @return array
     */
    public function errors(): array
    {
        return $this->errors;
    }
}
