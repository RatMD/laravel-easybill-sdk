<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasLocalQueryMethods;

/**
 * Manage webhook subscriptions.
 */
class WebhookResource extends CrudResource
{
    use HasLocalQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/webhooks';
}
