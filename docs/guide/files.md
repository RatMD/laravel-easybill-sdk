# Work with files

Choose [attachments](/reference/resources/attachments) for supporting files and [incoming documents](/reference/resources/incoming-documents) for supplier invoices or credit notes.

## Upload a file

Pass a filename and raw bytes, an open resource or a PSR-7 stream. The SDK builds the multipart request. A local path passed as a string becomes the file contents.

~~~php
use Rat\EasyBill\Resources\IncomingDocumentResource;

$incoming = app(IncomingDocumentResource::class);
$stream = fopen($localPath, 'rb');
if ($stream === false) {
    throw new RuntimeException('Cannot open invoice file.');
}

try {
    $record = $incoming->upload('invoice.pdf', $stream);
} finally {
    if (is_resource($stream)) {
        fclose($stream);
    }
}
~~~

## Check processing

Processing is asynchronous. Save the UUID and check the status in a later job. Inspect the returned fields before calling `done()`.

~~~php
$current = $incoming->read($record['id']);
$files = $incoming->files($current['id']);

if (!empty($files['items'])) {
    $bytes = $incoming->downloadFile($current['id'], $files['items'][0]['id']);
}
~~~

## Download a stored format

For an outgoing document, `pdf()` returns the standard PDF. `download()` requests a specific format using the Accept header. HTTP 406 means the requested format is unavailable.

~~~php
use Rat\EasyBill\Enums\DownloadFormat;
use Rat\EasyBill\Resources\DocumentResource;

$documents = app(DocumentResource::class);
$xml = $documents->download($documentId, DownloadFormat::XRECHNUNG_3_0_1);
~~~

Downloads return the entire file as a string. Allow enough memory for the response. Use [document versions](/reference/resources/document-versions) to retrieve a file from an earlier revision.
