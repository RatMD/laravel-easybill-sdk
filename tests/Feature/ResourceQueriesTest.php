<?php declare(strict_types=1);

use GuzzleHttp\Psr7\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Rat\EasyBill\Enums\CustomerType;
use Rat\EasyBill\Enums\DocumentPDFType;
use Rat\EasyBill\Exceptions\AuthenticationException;
use Rat\EasyBill\Resources\CustomerResource;
use Rat\EasyBill\Resources\DocumentResource;
use Rat\EasyBill\Resources\IncomingDocumentResource;

test('creates, updates and deletes a supplier using explicit fields', function () {
    $customers = app(CustomerResource::class);
    $input = ['company_name' => 'Example', 'last_name' => null];
    $this->respond($input + ['id' => 42], 201);
    $record = $customers->create($input, ['type' => CustomerType::SUPPLIER]);
    expect($this->http->getLastRequest()->getUri()->getQuery())->toBe('type=SUPPLIER')
        ->and($record['id'])->toBe(42);

    $this->respond(['id' => 42, 'document_pdf_type' => 'auto']);
    $customers->update(42, ['document_pdf_type' => DocumentPDFType::AUTO]);
    expect(json_decode((string) $this->http->getLastRequest()->getBody(), true))
        ->toBe(['document_pdf_type' => 'auto']);

    $this->http->append(new Response(204));
    expect($customers->delete(42))->toBeTrue();
});

test('collects remaining pages and preserves remote filters', function (string $method) {
    foreach ([2, 3] as $page) {
        $this->respond(['page' => $page, 'pages' => 3, 'items' => [['id' => $page]]]);
    }
    $rows = app(CustomerResource::class)->$method(['country' => 'DE', 'page' => 2, 'limit' => 1]);
    expect($rows)->toBeInstanceOf(Collection::class)
        ->and($rows->pluck('id')->all())->toBe([2, 3])
        ->and($this->http->getLastRequest()->getUri()->getQuery())->toContain('page=3', 'country=DE', 'limit=1');
})->with(['all', 'findBy']);

test('uses the pagination metadata returned by easybill', function () {
    $this->respond(['items' => [['id' => 8]], 'page' => 2, 'pages' => 2, 'limit' => 7, 'total' => 8]);
    $page = app(DocumentResource::class)->paginate(['page' => 2, 'limit' => 7]);
    expect($page)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($page->items())->toBe([['id' => 8]])
        ->and($page->total())->toBe(8)
        ->and($page->perPage())->toBe(7)
        ->and($page->currentPage())->toBe(2)
        ->and($page->lastPage())->toBe(2);
});

test('requests one result for a first match and handles empty pages', function () {
    $customers = app(CustomerResource::class);
    $this->respond(['items' => [['id' => 7]], 'pages' => 5]);
    expect($customers->findOneBy(['country' => 'DE']))->toBe(['id' => 7])
        ->and($this->http->getLastRequest()->getUri()->getQuery())->toContain('limit=1', 'country=DE');
    $this->respond(['items' => []]);
    expect($customers->first())->toBeNull();
});

test('keeps raw search fields and transfers a mandate by customer ID', function () {
    $customers = app(CustomerResource::class);
    $this->respond(['items' => [['id' => 3, 'document_pdf_type' => 'future']]]);
    $customer = $customers->search(' Example ')['items'][0];
    expect($customer['document_pdf_type'])->toBe('future');
    $this->respond(['customer_id' => 3]);
    expect($customers->transferSepaMandate($customer['id']))->toBe(['customer_id' => 3]);
});

test('find returns null only on 404', function () {
    $customers = app(CustomerResource::class);
    $this->respond(['id' => 13]);
    expect($customers->find(13))->toBe(['id' => 13]);
    $this->respond([], 404);
    expect($customers->find(13))->toBeNull();
    $this->respond([], 401);
    expect(fn () => $customers->find(13))->toThrow(AuthenticationException::class);
});

test('supports string IDs on incoming documents', function () {
    $this->respond(['id' => 'a/b']);
    expect(app(IncomingDocumentResource::class)->find('a/b'))->toBe(['id' => 'a/b'])
        ->and($this->http->getLastRequest()->getUri()->getPath())->toEndWith('/a%2Fb');
});
