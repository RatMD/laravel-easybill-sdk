<?php declare(strict_types=1);

namespace Rat\EasyBill\Concerns;

use BackedEnum;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Filter records locally when easybill only accepts page and limit.
 */
trait HasLocalQueryMethods
{
    use HasQueryMethods {
        paginate as private remotePage;
        all as private remoteRecords;
    }

    /**
     * Apply field filters before selecting the requested page.
     * @param array $query
     * @return LengthAwarePaginator<int, array>
     */
    public function paginate(array $query = []): LengthAwarePaginator
    {
        $filters = $query;
        unset($filters['page'], $filters['limit']);
        if (!$filters) {
            return $this->remotePage($query);
        }

        ['page' => $page, 'limit' => $limit] = $this->pageOptions($query, 100);
        $matches = $this->all($filters);

        return new LengthAwarePaginator(
            items: $matches->forPage($page, $limit)->values(),
            total: $matches->count(),
            perPage: $limit,
            currentPage: $page,
            options: ['path' => LengthAwarePaginator::resolveCurrentPath()],
        );
    }

    /**
     * Collect matching records from the requested offset onward.
     * @param array $query
     * @return Collection<int, array>
     */
    public function all(array $query = []): Collection
    {
        ['page' => $page, 'limit' => $limit] = $this->pageOptions($query, 1000);
        unset($query['page'], $query['limit']);
        if (!$query) {
            return $this->remoteRecords(compact('page', 'limit'));
        }

        return $this->remoteRecords()
            ->filter(function (array $item) use ($query): bool {
                foreach ($query as $field => $expected) {
                    if (!array_key_exists($field, $item) || !$this->matchesValue($item[$field], $expected)) {
                        return false;
                    }
                }
                return true;
            })
            ->slice(($page - 1) * $limit)
            ->values();
    }

    /**
     * Match exact field values, enum values or a list of alternatives.
     * @param mixed $actual
     * @param mixed $expected
     * @return bool
     */
    private function matchesValue(mixed $actual, mixed $expected): bool
    {
        if (is_string($expected) && str_contains($expected, ',')) {
            $expected = array_map('trim', explode(',', $expected));
        }

        foreach (is_array($expected) ? $expected : [$expected] as $value) {
            if ($actual === ($value instanceof BackedEnum ? $value->value : $value)) {
                return true;
            }
        }

        return false;
    }
}
