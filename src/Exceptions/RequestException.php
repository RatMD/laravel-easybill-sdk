<?php declare(strict_types=1);

namespace Rat\EasyBill\Exceptions;

use Psr\Http\Message\ResponseInterface;

class RequestException extends SDKException
{
    /**
     * Select the appropriate SDK exception for an HTTP error response.
     * @param ResponseInterface $response
     * @return RequestException
     */
    public static function fromResponse(ResponseInterface $response): RequestException
    {
        $status = $response->getStatusCode();
        $decoded = json_decode((string) $response->getBody(), true);
        $message = $decoded['message'] ?? $decoded['error'] ?? null;
        if (!is_string($message)) {
            $message = "easybill request failed with status {$status}.";
        }
        $retry = $response->getHeaderLine('Retry-After');
        $context = ['status' => $status];

        return match (true) {
            $status === 401, $status === 403 => new AuthenticationException($message, $status, $context),
            $status === 404 => new ResourceNotFoundException($message, $status, $context),
            $status === 400, $status === 422 =>
                new ValidationException($message, $status, (array) ($decoded['errors'] ?? []), $context),
            $status === 429 => new RateLimitException(is_numeric($retry) ? (int) $retry : null),
            $status >= 500 => new ServerException($message, $status, $context),
            default => new RequestException($message, $status, $context),
        };
    }
}
