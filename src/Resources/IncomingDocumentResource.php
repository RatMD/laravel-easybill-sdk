<?php declare(strict_types=1);

namespace Rat\EasyBill\Resources;

use Rat\EasyBill\Abstracts\Resource;
use Rat\EasyBill\Concerns\HasQueryMethods;
use Rat\EasyBill\Concerns\Searchable;
use Rat\EasyBill\Concerns\UploadsFile;
use Rat\EasyBill\Enums\HTTPMethod;
use Rat\EasyBill\Exceptions\ResourceNotFoundException;

class IncomingDocumentResource extends Resource
{
    use HasQueryMethods;
    use UploadsFile;
    use Searchable;

    /**
     * @inheritdoc
     */
    protected string $endpoint = '/incoming-documents';

    /**
     * Read a record by ID and return null only for HTTP 404.
     * @param string $id
     * @return null|array
     */
    public function find(string $id): ?array
    {
        try {
            return $this->read($id);
        } catch (ResourceNotFoundException) {
            return null;
        }
    }

    /**
     * Retrieve one page of incoming documents.
     * @param array $query
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->call(HTTPMethod::GET, query: $query);
    }

    /**
     * Retrieve an incoming document by ID.
     * @param string $id
     * @return array
     */
    public function read(string $id): array
    {
        return $this->call(HTTPMethod::GET, rawurlencode($id));
    }

    /**
     * Update the details of an incoming document.
     * @param string $id
     * @param array $payload
     * @return array
     */
    public function update(string $id, array $payload): array
    {
        return $this->call(HTTPMethod::PUT, rawurlencode($id), body: $payload);
    }

    /**
     * Delete an incoming document by ID.
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool
    {
        return $this->call(HTTPMethod::DELETE, rawurlencode($id));
    }

    /**
     * Finalize an incoming document and assign its internal number.
     * @param string $id
     * @return array
     */
    public function done(string $id): array
    {
        return $this->call(HTTPMethod::PUT, rawurlencode($id) . '/done');
    }

    /**
     * List the files associated with an incoming document.
     * @param string $id
     * @param array $query
     * @return array
     */
    public function files(string $id, array $query = []): array
    {
        return $this->call(HTTPMethod::GET, rawurlencode($id) . '/files', query: $query);
    }

    /**
     * Download a file using the incoming document and file UUIDs.
     * @param string $id
     * @param string $fileId
     * @return string
     */
    public function downloadFile(string $id, string $fileId): string
    {
        return $this->call(
            HTTPMethod::GET,
            rawurlencode($id) . '/files/' . rawurlencode($fileId) . '/download',
            headers: ['Accept' => 'application/octet-stream'],
            binary: true,
        );
    }
}
