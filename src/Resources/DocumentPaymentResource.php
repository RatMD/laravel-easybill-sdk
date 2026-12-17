<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\Resource;
use Rat\EasyBill\Concerns\FindsById;
use Rat\EasyBill\Concerns\HasQueryMethods;
use Rat\EasyBill\Enums\HTTPMethod;

class DocumentPaymentResource extends Resource
{
    use FindsById;
    use HasQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/document-payments';

    /**
     * Retrieve one page of document payments.
     * @param array $query
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->call(HTTPMethod::GET, query: $query);
    }

    /**
     * Create a document payment and return its details.
     * @param array $payload
     * @param array $query
     * @return array
     */
    public function create(array $payload, array $query = []): array
    {
        return $this->call(HTTPMethod::POST, body: $payload, query: $query);
    }

    /**
     * Retrieve a document payment by ID.
     * @param int $id
     * @return array
     */
    public function read(int $id): array
    {
        return $this->call(HTTPMethod::GET, (string) $id);
    }

    /**
     * Delete a document payment by ID.
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->call(HTTPMethod::DELETE, (string) $id);
    }
}
