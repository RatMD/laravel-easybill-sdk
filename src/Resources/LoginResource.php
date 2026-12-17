<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\Resource;
use Rat\EasyBill\Concerns\FindsById;
use Rat\EasyBill\Concerns\HasLocalQueryMethods;
use Rat\EasyBill\Enums\HTTPMethod;

class LoginResource extends Resource
{
    use FindsById;
    use HasLocalQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/logins';

    /**
     * Retrieve one page of logins.
     * @param array $query
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->call(HTTPMethod::GET, query: $query);
    }

    /**
     * Retrieve a login by ID.
     * @param int $id
     * @return array
     */
    public function read(int $id): array
    {
        return $this->call(HTTPMethod::GET, (string) $id);
    }
}
