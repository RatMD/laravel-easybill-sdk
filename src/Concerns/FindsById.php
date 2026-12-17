<?php declare(strict_types=1);

namespace Rat\EasyBill\Concerns;

use Rat\EasyBill\Exceptions\ResourceNotFoundException;

/**
 * Look up records with numeric IDs.
 */
trait FindsById
{
    /**
     * Retrieve a record by its numeric ID.
     * @param int $id
     * @return array
     */
    abstract public function read(int $id): array;

    /**
     * Read a record by ID and return null only for HTTP 404.
     * @param int $id
     * @return null|array
     */
    public function find(int $id): ?array
    {
        try {
            return $this->read($id);
        } catch (ResourceNotFoundException) {
            return null;
        }
    }
}
