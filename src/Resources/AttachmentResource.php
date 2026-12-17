<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\Resource;
use Rat\EasyBill\Concerns\FindsById;
use Rat\EasyBill\Concerns\HasLocalQueryMethods;
use Rat\EasyBill\Concerns\UploadsFile;
use Rat\EasyBill\Enums\HTTPMethod;

class AttachmentResource extends Resource
{
    use FindsById;
    use HasLocalQueryMethods;
    use UploadsFile;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/attachments';

    /**
     * Retrieve one page of attachments.
     * @param array $query
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->call(HTTPMethod::GET, query: $query);
    }

    /**
     * Retrieve an attachment by ID.
     * @param int $id
     * @return array
     */
    public function read(int $id): array
    {
        return $this->call(HTTPMethod::GET, (string) $id);
    }

    /**
     * Update the details of an attachment.
     * @param int $id
     * @param array $payload
     * @return array
     */
    public function update(int $id, array $payload): array
    {
        return $this->call(HTTPMethod::PUT, (string) $id, body: $payload);
    }

    /**
     * Delete an attachment by ID.
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->call(HTTPMethod::DELETE, (string) $id);
    }

    /**
     * Download the original attachment bytes.
     * @param int $id
     * @return string
     */
    public function content(int $id): string
    {
        return $this->call(HTTPMethod::GET, "{$id}/content", headers: ['Accept' => '*/*'], binary: true);
    }
}
