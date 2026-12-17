<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasQueryMethods;

/**
 * Manage SEPA payment records for bank export.
 */
class SEPAPaymentResource extends CrudResource
{
    use HasQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/sepa-payments';
}
