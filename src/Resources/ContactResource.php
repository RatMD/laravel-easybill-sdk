<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\Resource;
use Rat\EasyBill\Enums\HTTPMethod;

class ContactResource extends Resource
{
    /**
     * @inheritdoc
     */
    protected string $endpoint = '/customers';

    /**
     * List contacts belonging to the specified customer.
     * @param int $customerId
     * @param array $query
     * @return array
     */
    public function list(int $customerId, array $query = []): array
    {
        return $this->call(HTTPMethod::GET, "{$customerId}/contacts", query: $query);
    }

    /**
     * Add a contact to the specified customer.
     * @param int $customerId
     * @param array $payload
     * @return array
     */
    public function create(int $customerId, array $payload): array
    {
        return $this->call(HTTPMethod::POST, "{$customerId}/contacts", body: $payload);
    }

    /**
     * Fetch a contact using both the customer ID and the contact ID.
     * @param int $customerId
     * @param int $id
     * @return array
     */
    public function read(int $customerId, int $id): array
    {
        return $this->call(HTTPMethod::GET, "{$customerId}/contacts/{$id}");
    }

    /**
     * Update a contact belonging to the specified customer.
     * @param int $customerId
     * @param int $id
     * @param array $payload
     * @return array
     */
    public function update(int $customerId, int $id, array $payload): array
    {
        return $this->call(HTTPMethod::PUT, "{$customerId}/contacts/{$id}", body: $payload);
    }

    /**
     * Remove a contact from the specified customer.
     * @param int $customerId
     * @param int $id
     * @return bool
     */
    public function delete(int $customerId, int $id): bool
    {
        return $this->call(HTTPMethod::DELETE, "{$customerId}/contacts/{$id}");
    }
}
