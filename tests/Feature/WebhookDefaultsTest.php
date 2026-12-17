<?php declare(strict_types=1);

test('does not expose a webhook route by default', function () {
    expect(app('router')->has('easybill-sdk.webhook.notify'))->toBeFalse();
});
