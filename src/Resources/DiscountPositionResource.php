<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasQueryMethods;

/**
 * Manage customer discounts for individual positions.
 */
class DiscountPositionResource extends CrudResource
{
    use HasQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/discounts/position';
}
