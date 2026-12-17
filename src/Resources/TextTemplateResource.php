<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasLocalQueryMethods;

/**
 * Manage reusable text templates.
 */
class TextTemplateResource extends CrudResource
{
    use HasLocalQueryMethods;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/text-templates';
}
