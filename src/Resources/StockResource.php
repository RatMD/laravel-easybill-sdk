<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\Resource;
use Rat\EasyBill\Concerns\FindsById;
use Rat\EasyBill\Concerns\HasQueryMethods;
use Rat\EasyBill\Enums\HTTPMethod;

class StockResource extends Resource
{
    use FindsById;
    use HasQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/stocks';

    /**
     * Retrieve one page of stock movements.
     * @param array $query
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->call(HTTPMethod::GET, query: $query);
    }

    /**
     * Create a stock movement and return its details.
     * @param array $payload
     * @return array
     */
    public function create(array $payload): array
    {
        return $this->call(HTTPMethod::POST, body: $payload);
    }

    /**
     * Retrieve a stock movement by ID.
     * @param int $id
     * @return array
     */
    public function read(int $id): array
    {
        return $this->call(HTTPMethod::GET, (string) $id);
    }
}
