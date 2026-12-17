<?php declare(strict_types=1);

namespace Rat\EasyBill\Concerns;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Query a paginated easybill endpoint through the resource's own client.
 */
trait HasQueryMethods
{
    /**
     * Fetch a raw page from easybill.
     * @param array $query
     * @return array
     */
    abstract public function list(array $query = []): array;

    /**
     * Wrap one page of records in a Laravel paginator.
     * @param array $query
     * @return LengthAwarePaginator<int, array>
     */
    public function paginate(array $query = []): LengthAwarePaginator
    {
        $query = $this->pageOptions($query, 100);
        $result = $this->list($query);
        $items = $result['items'] ?? [];

        return new LengthAwarePaginator(
            items: $items,
            total: (int) ($result['total'] ?? count($items)),
            perPage: max(1, (int) ($result['limit'] ?? $query['limit'])),
            currentPage: (int) ($result['page'] ?? $query['page']),
            options: ['path' => LengthAwarePaginator::resolveCurrentPath()],
        );
    }

    /**
     * Collect every remaining page, keeping the filters and page size.
     * @param array $query
     * @return Collection<int, array>
     */
    public function all(array $query = []): Collection
    {
        $query = $this->pageOptions($query, 1000);
        $items = [];

        do {
            $result = $this->list($query);
            foreach ($result['items'] ?? [] as $item) {
                $items[] = $item;
            }
            $query['page']++;
        } while ($query['page'] <= ($result['pages'] ?? 1));

        return new Collection($items);
    }

    /**
     * Return the first record on the requested page or null if empty.
     * @param array $query
     * @return null|array
     */
    public function first(array $query = []): ?array
    {
        $query['limit'] ??= 1;
        return $this->paginate($query)->items()[0] ?? null;
    }

    /**
     * Collect records matching the supplied filters across pages.
     * @param array $query
     * @return Collection<int, array>
     */
    public function findBy(array $query): Collection
    {
        return $this->all($query);
    }

    /**
     * Return the first matching record or null.
     * @param array $query
     * @return null|array
     */
    public function findOneBy(array $query): ?array
    {
        return $this->first($query);
    }

    /**
     * Keep page numbers and batch sizes within easybill's supported range.
     * @param array $query
     * @param int $defaultLimit
     * @return array
     */
    private function pageOptions(array $query, int $defaultLimit): array
    {
        $query['page'] = max(1, (int) ($query['page'] ?? 1));
        $query['limit'] = max(1, min(1000, (int) ($query['limit'] ?? $defaultLimit)));
        return $query;
    }
}
