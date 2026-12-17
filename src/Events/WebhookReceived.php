<?php declare(strict_types=1);

namespace Rat\EasyBill\Events;

readonly class WebhookReceived
{
    /**
     * Capture the event name, payload, delivery timestamp and account.
     * @param string $event
     * @param array $payload
     * @param string $delivery
     * @param null|string $account
     * @return void
     */
    public function __construct(
        public string $event,
        public array $payload,
        public string $delivery,
        public ?string $account = null,
    ) {}
}
