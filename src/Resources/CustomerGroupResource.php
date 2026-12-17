<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasLocalQueryMethods;

/**
 * Manage customer groups.
 */
class CustomerGroupResource extends CrudResource
{
    use HasLocalQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/customer-groups';
}
