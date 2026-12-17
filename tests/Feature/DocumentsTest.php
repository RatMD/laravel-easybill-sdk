<?php declare(strict_types=1);

use GuzzleHttp\Psr7\Response;
use Rat\EasyBill\Enums\DocumentPositionType;
use Rat\EasyBill\Enums\DocumentType;
use Rat\EasyBill\Enums\DownloadFormat;
use Rat\EasyBill\Enums\PDFTemplateType;
use Rat\EasyBill\Resources\DocumentResource;
use Rat\EasyBill\Resources\PDFTemplateResource;

test('creates a draft, updates it, finalizes it and downloads its XRechnung', function () {
    $documents = app(DocumentResource::class);
    $this->respond(['id' => 8, 'is_draft' => true], 201);
    $draft = $documents->create([
        'customer_id' => 42,
        'type' => DocumentType::INVOICE,
        'items' => [['type' => DocumentPositionType::TEXT, 'description' => 'Example']],
    ]);
    $body = json_decode((string) $this->http->getLastRequest()->getBody(), true);
    expect($body['type'])->toBe('INVOICE')->and($body['items'][0]['type'])->toBe('TEXT');
    $this->respond($draft);
    $documents->update($draft['id'], ['title' => 'Invoice'], ['refresh_customer_data' => false]);
    expect($this->http->getLastRequest()->getUri()->getQuery())->toBe('refresh_customer_data=false');
    $this->respond(['id' => 8, 'is_draft' => false]);
    expect($documents->done(8)['is_draft'])->toBeFalse();
    $this->http->append(new Response(200, ['Content-Type' => 'application/xml'], '<invoice/>'));
    expect($documents->download(8, DownloadFormat::XRECHNUNG_3_0_1))->toBe('<invoice/>')
        ->and($this->http->getLastRequest()->getHeaderLine('Accept'))->toBe('application/xml;format=xrechnung;version=3.0.1');
});

test('serializes multiple PDF template types and rejects empty searches', function () {
    $this->respond(['items' => []]);
    app(PDFTemplateResource::class)->list(['type' => [PDFTemplateType::INVOICE, PDFTemplateType::ORDER]]);
    expect($this->http->getLastRequest()->getUri()->getQuery())->toBe('type=INVOICE%2CORDER')
        ->and(fn () => app(DocumentResource::class)->search(' '))->toThrow(InvalidArgumentException::class);
});
