<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasQueryMethods;
use Rat\EasyBill\Concerns\Searchable;

/**
 * Manage catalogue positions.
 */
class PositionResource extends CrudResource
{
    use HasQueryMethods;
    use Searchable;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/positions';
}
