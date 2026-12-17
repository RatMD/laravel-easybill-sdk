<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\Resource;
use Rat\EasyBill\Concerns\FindsById;
use Rat\EasyBill\Concerns\HasQueryMethods;
use Rat\EasyBill\Enums\HTTPMethod;

class PostBoxResource extends Resource
{
    use FindsById;
    use HasQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/post-boxes';

    /**
     * Retrieve one page of post box entries.
     * @param array $query
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->call(HTTPMethod::GET, query: $query);
    }

    /**
     * Retrieve a post box entry by ID.
     * @param int $id
     * @return array
     */
    public function read(int $id): array
    {
        return $this->call(HTTPMethod::GET, (string) $id);
    }

    /**
     * Delete a post box entry by ID.
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->call(HTTPMethod::DELETE, (string) $id);
    }
}
