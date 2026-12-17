<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\Resource;
use Rat\EasyBill\Enums\HTTPMethod;

class PDFTemplateResource extends Resource
{
    /**
     * @inheritdoc
     */
    protected string $endpoint = '/pdf-templates';

    /**
     * List PDF templates, optionally filtered by document type.
     * @param array $query
     * @return array
     */
    public function list(array $query = []): array
    {
        if (is_array($query['type'] ?? null)) {
            $query['type'] = implode(',', array_map(
                static fn ($type) => $type instanceof \BackedEnum ? $type->value : $type,
                $query['type']
            ));
        }
        return $this->call(HTTPMethod::GET, query: $query);
    }
}
