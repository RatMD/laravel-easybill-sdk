<?php declare(strict_types=1);

namespace Rat\EasyBill\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Cache;
use Rat\EasyBill\Events\WebhookReceived;
use Rat\EasyBill\Events\Webhooks;

final class ProcessWebhook implements ShouldQueue, ShouldBeEncrypted
{
    use Queueable;

    public const EVENTS = [
        'document.create' => Webhooks\DocumentCreated::class,
        'document.update' => Webhooks\DocumentUpdated::class,
        'document.deleted' => Webhooks\DocumentDeleted::class,
        'customer.create' => Webhooks\CustomerCreated::class,
        'customer.update' => Webhooks\CustomerUpdated::class,
        'customer.delete' => Webhooks\CustomerDeleted::class,
        'contact.create' => Webhooks\ContactCreated::class,
        'contact.update' => Webhooks\ContactUpdated::class,
        'contact.delete' => Webhooks\ContactDeleted::class,
        'position.create' => Webhooks\PositionCreated::class,
        'position.update' => Webhooks\PositionUpdated::class,
        'position.delete' => Webhooks\PositionDeleted::class,
        'postbox.create' => Webhooks\PostBoxCreated::class,
        'postbox.update' => Webhooks\PostBoxUpdated::class,
        'postbox.delete' => Webhooks\PostBoxDeleted::class,
        'sepa-payment.create' => Webhooks\SepaPaymentCreated::class,
        'sepa-payment.update' => Webhooks\SepaPaymentUpdated::class,
        'sepa-payment.delete' => Webhooks\SepaPaymentDeleted::class,
        'task.create' => Webhooks\TaskCreated::class,
        'task.update' => Webhooks\TaskUpdated::class,
        'task.delete' => Webhooks\TaskDeleted::class,
        'project.create' => Webhooks\ProjectCreated::class,
        'project.update' => Webhooks\ProjectUpdated::class,
        'project.delete' => Webhooks\ProjectDeleted::class,
        'document.completed' => Webhooks\DocumentCompleted::class,
        'document.payment_add' => Webhooks\DocumentPaymentAdded::class,
        'document.payment_delete' => Webhooks\DocumentPaymentDeleted::class,
        'postbox.sent' => Webhooks\PostBoxSent::class,
        'postbox.fail' => Webhooks\PostBoxFailed::class,
        'sepa-payment.exported' => Webhooks\SepaPaymentExported::class,
    ];

    /**
     * Prepare an authenticated webhook for processing.
     * @param WebhookReceived $webhook
     * @return void
     */
    public function __construct(public readonly WebhookReceived $webhook) {}

    /**
     * Dispatch the webhook once per delivery within the configured cache window.
     * @return void
     */
    public function handle(): void
    {
        $ttl = (int) config('easybill-sdk.webhook.deduplicate_seconds', 86400);
        if ($ttl <= 0) {
            $this->dispatchEvents();
            return;
        }

        $key = 'easybill:webhook:' . hash('sha256', serialize($this->webhook));
        Cache::lock($key . ':lock', 60)->block(3, function () use ($key, $ttl) {
            if (!Cache::has($key)) {
                $this->dispatchEvents();
                Cache::put($key, true, $ttl);
            }
        });
    }

    /**
     * Dispatch the generic event followed by the matching typed event, if known.
     * @return void
     */
    private function dispatchEvents(): void
    {
        $hook = $this->webhook;
        event($hook);
        $class = self::EVENTS[$hook->event] ?? null;
        if ($class !== null) {
            event(new $class($hook->event, $hook->payload, $hook->delivery, $hook->account));
        }
    }
}
