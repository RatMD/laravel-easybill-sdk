<?php declare(strict_types=1);

use GuzzleHttp\Psr7\Response;
use Rat\EasyBill\Enums\DocumentTargetType;
use Rat\EasyBill\Enums\SendType;

// Method, URL, status and response kind from easybill Swagger 1.112.0.
dataset('operations', function () {
    $rows = json_decode(file_get_contents(__DIR__ . '/../operations.json'), true, flags: JSON_THROW_ON_ERROR);
    foreach ($rows as $row) {
        yield $row[3] . ' ' . $row[4] => $row;
    }
});

test('serializes the operation and handles its response', function (
    string $resource, string $method, array $args, string $verb, string $path, int $status, string $kind
) {
    $expected = match ($kind) {
        'bool' => true,
        'string' => "\0\xffbinary",
        'array' => ['id' => 42],
    };
    if ($kind === 'array') {
        $this->respond($expected, $status);
    } else {
        $this->http->append(new Response($status, [], $kind === 'string' ? $expected : ''));
    }
    if ($method === 'send') {
        $args[1] = SendType::from($args[1]);
    } elseif ($method === 'convert') {
        $args[1] = DocumentTargetType::from($args[1]);
    }

    $api = app("Rat\\EasyBill\\Resources\\{$resource}Resource");
    expect($api->$method(...$args))->toBe($expected);
    $request = $this->http->getLastRequest();
    expect($request->getMethod())->toBe($verb)
        ->and($request->getUri()->getPath())->toBe('/rest/v1' . $path)
        ->and($request->getHeaderLine('Authorization'))->toBe('Bearer offline');

    if ($method === 'upload') {
        expect($request->getHeaderLine('Content-Type'))->toStartWith('multipart/form-data;')
            ->and((string) $request->getBody())->toContain('name="file"', 'filename="sample.pdf"', '%PDF-1.7');
    } elseif ($method === 'search') {
        expect($request->getUri()->getQuery())->toBe('query=Sample');
    } elseif (is_array(end($args))) {
        expect($request->getHeaderLine('Content-Type'))->toBe('application/json')
            ->and(json_decode((string) $request->getBody(), true))->toBe(end($args));
    } else {
        expect((string) $request->getBody())->toBe('');
    }
})->with('operations');
