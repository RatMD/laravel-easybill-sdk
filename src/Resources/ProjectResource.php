<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasQueryMethods;

/**
 * Manage projects and their budgets.
 */
class ProjectResource extends CrudResource
{
    use HasQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/projects';
}
