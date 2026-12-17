<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasQueryMethods;

/**
 * Manage time tracking entries.
 */
class TimeTrackingResource extends CrudResource
{
    use HasQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/time-trackings';
}
