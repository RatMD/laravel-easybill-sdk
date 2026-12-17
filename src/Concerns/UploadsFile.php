<?php declare(strict_types=1);

namespace Rat\EasyBill\Concerns;

use Psr\Http\Message\StreamInterface;
use Rat\EasyBill\Enums\HTTPMethod;

trait UploadsFile
{
    /**
     * Upload file contents or a stream as a multipart request.
     * @param string $filename
     * @param string|resource|StreamInterface $contents
     * @return array
     * @throws \InvalidArgumentException
     */
    public function upload(string $filename, mixed $contents): array
    {
        if ($filename === '' || preg_match('/[\r\n"]/', $filename)) {
            throw new \InvalidArgumentException('Invalid upload filename.');
        }

        return $this->call(HTTPMethod::POST, options: [
            'multipart' => [[
                'name' => 'file',
                'filename' => $filename,
                'contents' => $contents,
            ]],
        ]);
    }
}
