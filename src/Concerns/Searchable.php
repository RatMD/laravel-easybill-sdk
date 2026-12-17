<?php declare(strict_types=1);

namespace Rat\EasyBill\Concerns;

use Rat\EasyBill\Enums\HTTPMethod;

trait Searchable
{
    /**
     * Run a full-text search and return one page of matching records.
     * @param string $term
     * @param array $query
     * @return array
     * @throws \InvalidArgumentException
     */
    public function search(string $term, array $query = []): array
    {
        if (trim($term) === '') {
            throw new \InvalidArgumentException('Missing search term.');
        }

        return $this->call(HTTPMethod::GET, 'search', query: ['query' => trim($term)] + $query);
    }
}
