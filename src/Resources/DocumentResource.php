<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\CrudResource;
use Rat\EasyBill\Concerns\HasQueryMethods;
use Rat\EasyBill\Concerns\Searchable;
use Rat\EasyBill\Enums\DocumentTargetType;
use Rat\EasyBill\Enums\DownloadFormat;
use Rat\EasyBill\Enums\HTTPMethod;
use Rat\EasyBill\Enums\SendType;

/**
 * Manage sales documents and their lifecycle.
 */
class DocumentResource extends CrudResource
{
    use HasQueryMethods;
    use Searchable;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/documents';

    /**
     * Finalize the document and return its updated data.
     * @param int $id
     * @param array $query
     * @return array
     */
    public function done(int $id, array $query = []): array
    {
        return $this->call(HTTPMethod::PUT, "{$id}/done", query: $query);
    }

    /**
     * Create a cancellation document for an eligible document.
     * @param int $id
     * @param array $query
     * @return array
     */
    public function cancel(int $id, array $query = []): array
    {
        return $this->call(HTTPMethod::POST, "{$id}/cancel", query: $query);
    }

    /**
     * Send the document through the selected delivery channel.
     * @param int $id
     * @param SendType $type
     * @param array $payload
     * @return bool
     */
    public function send(int $id, SendType $type, array $payload): bool
    {
        return $this->call(HTTPMethod::POST, "{$id}/send/{$type->value}", body: $payload);
    }

    /**
     * Download the standard PDF as raw bytes.
     * @param int $id
     * @return string
     */
    public function pdf(int $id): string
    {
        return $this->call(HTTPMethod::GET, "{$id}/pdf", headers: ['Accept' => 'application/pdf'], binary: true);
    }

    /**
     * Download the stored document format selected by the Accept header.
     * @param int $id
     * @param DownloadFormat|string $accept
     * @return string
     */
    public function download(int $id, DownloadFormat|string $accept = DownloadFormat::PDF): string
    {
        return $this->call(
            HTTPMethod::GET,
            "{$id}/download",
            headers: ['Accept' => $accept instanceof DownloadFormat ? $accept->value : $accept],
            binary: true,
        );
    }

    /**
     * Download a JPEG preview using the requested page range.
     * @param int $id
     * @param array $query
     * @return string
     */
    public function jpg(int $id, array $query = []): string
    {
        return $this->call(
            HTTPMethod::GET,
            "{$id}/jpg",
            query: $query,
            headers: ['Accept' => 'image/jpeg'],
            binary: true,
        );
    }

    /**
     * Create a related document of the requested target type.
     * @param int $id
     * @param DocumentTargetType $type
     * @param array $query
     * @return array
     */
    public function convert(int $id, DocumentTargetType $type, array $query = []): array
    {
        return $this->call(HTTPMethod::POST, "{$id}/{$type->value}", query: $query);
    }
}
