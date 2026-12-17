<?php declare(strict_types=1);

use GuzzleHttp\Psr7\Response;
use Rat\EasyBill\Resources\CustomerGroupResource;
use Rat\EasyBill\Resources\TaskResource;

test('filters across pages before paginating locally', function () {
    foreach ([1, 2] as $page) {
        $this->respond(['page' => $page, 'pages' => 2, 'items' => [
            ['id' => $page, 'name' => 'A'], ['id' => 99, 'name' => 'B'],
        ]]);
    }
    $list = app(CustomerGroupResource::class)->paginate(['name' => 'A', 'page' => 2, 'limit' => 1]);
    expect($list->items()[0]['id'])->toBe(2)
        ->and($list->lastPage())->toBe(2)
        ->and($list->total())->toBe(2)
        ->and($list->perPage())->toBe(1)
        ->and($list->currentPage())->toBe(2);
});

test('keeps pagination parameters out of local attribute filters', function () {
    $this->respond(['items' => [['id' => 42]]]);
    expect(app(CustomerGroupResource::class)->all())->toHaveCount(1);
    $this->respond(['items' => []]);
    expect(app(CustomerGroupResource::class)->paginate()->total())->toBe(0);
});

test('persists and deletes a customer group', function () {
    $row = ['name' => 'A', 'number' => 'A1'];
    $this->respond($row + ['id' => 3], 201);
    $groups = app(CustomerGroupResource::class);
    $group = $groups->create($row);
    $this->respond(['id' => 3, 'name' => 'B', 'number' => 'A1']);
    expect($groups->update($group['id'], ['name' => 'B'])['name'])->toBe('B');
    $this->http->append(new Response(204));
    expect($groups->delete($group['id']))->toBeTrue();
});

test('filters across pages without sending local conditions to easybill', function () {
    $this->respond(['pages' => 2, 'items' => [['id' => 1, 'name' => 'A']]]);
    $this->respond(['pages' => 2, 'items' => [['id' => 2, 'name' => 'B']]]);
    $groups = app(CustomerGroupResource::class);
    expect($groups->findBy(['name' => ['B', 'C']])->all())->toBe([['id' => 2, 'name' => 'B']])
        ->and($this->http->getLastRequest()->getUri()->getQuery())->not->toContain('name');
    $this->respond(['items' => [['name' => 'A'], ['name' => 'B']]]);
    expect($groups->findOneBy(['name' => 'B']))->toBe(['name' => 'B']);
});

test('fetches just one remote page when there are no local filters', function () {
    $this->respond(['page' => 3, 'pages' => 5, 'total' => 5, 'limit' => 1, 'items' => [['id' => 3]]]);
    $page = app(TaskResource::class)->paginate(['page' => 3, 'limit' => 1]);
    expect($page->total())->toBe(5)
        ->and($this->http->getLastRequest()->getUri()->getQuery())->toContain('page=3', 'limit=1');
});
