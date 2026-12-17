<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\Resource;
use Rat\EasyBill\Enums\HTTPMethod;

class DocumentVersionResource extends Resource
{
    /**
     * @inheritdoc
     */
    protected string $endpoint = '/documents';

    /**
     * List historical versions of a document.
     * @param int $id
     * @param array $query
     * @return array
     */
    public function list(int $id, array $query = []): array
    {
        return $this->call(HTTPMethod::GET, "{$id}/versions", query: $query);
    }

    /**
     * Retrieve a specific version of the parent document.
     * @param int $id
     * @param int $versionId
     * @return array
     */
    public function read(int $id, int $versionId): array
    {
        return $this->call(HTTPMethod::GET, "{$id}/versions/{$versionId}");
    }

    /**
     * Download the PDF or XML bytes of one historical version item.
     * @param int $id
     * @param int $versionId
     * @param int $versionItemId
     * @return string
     */
    public function download(int $id, int $versionId, int $versionItemId): string
    {
        return $this->call(
            HTTPMethod::GET,
            "{$id}/versions/{$versionId}/items/{$versionItemId}/download",
            headers: ['Accept' => 'application/pdf, text/xml'],
            binary: true,
        );
    }
}
