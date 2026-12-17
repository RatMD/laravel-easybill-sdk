<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasQueryMethods;
use Rat\EasyBill\Concerns\Searchable;
use Rat\EasyBill\Enums\HTTPMethod;

/**
 * Manage customers and suppliers.
 */
class CustomerResource extends CrudResource
{
    use HasQueryMethods;
    use Searchable;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/customers';

    /**
     * Transfer the customer's stored SEPA mandate to the connected payment provider.
     * @param int $id
     * @return array
     */
    public function transferSepaMandate(int $id): array
    {
        return $this->call(HTTPMethod::POST, "{$id}/sepa-mandate/transfer");
    }
}
