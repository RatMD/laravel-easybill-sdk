<?php declare(strict_types=1);

namespace Rat\EasyBill\Abstracts;

use Rat\EasyBill\Concerns\FindsById;
use Rat\EasyBill\Enums\HTTPMethod;

abstract class CrudResource extends Resource
{
    use FindsById;

    /**
     * List records using optional filters and pagination.
     * @param array $query
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->call(HTTPMethod::GET, query: $query);
    }

    /**
     * Create a record from writable fields and optional query parameters.
     * @param array $payload
     * @param array $params
     * @return array
     */
    public function create(array $payload, array $params = []): array
    {
        return $this->call(HTTPMethod::POST, body: $payload, query: $params);
    }

    /**
     * Fetch a single record by its remote ID.
     * @param int $id
     * @return array
     */
    public function read(int $id): array
    {
        return $this->call(HTTPMethod::GET, (string) $id);
    }

    /**
     * Update a record and return the API response.
     * @param int $id
     * @param array $payload
     * @param array $params
     * @return array
     */
    public function update(int $id, array $payload, array $params = []): array
    {
        return $this->call(HTTPMethod::PUT, (string) $id, $payload, $params);
    }

    /**
     * Delete a record by its remote ID.
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->call(HTTPMethod::DELETE, (string) $id);
    }
}
