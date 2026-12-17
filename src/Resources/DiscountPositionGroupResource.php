<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasQueryMethods;

/**
 * Manage customer discounts for position groups.
 */
class DiscountPositionGroupResource extends CrudResource
{
    use HasQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/discounts/position-group';
}
