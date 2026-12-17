<?php declare(strict_types=1);

test('matches the documented enum values from Swagger 1.112.0', function () {
    $values = json_decode(file_get_contents(__DIR__ . '/../enums.json'), true, flags: JSON_THROW_ON_ERROR);
    foreach ($values as $name => $expected) {
        $class = "Rat\\EasyBill\\Enums\\{$name}";
        $actual = array_column($class::cases(), 'value');
        sort($expected);
        sort($actual);
        $this->assertSame($expected, $actual, $name);
    }
});
