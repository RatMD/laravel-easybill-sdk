<?php declare(strict_types=1);

namespace Rat\EasyBill\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Bus;
use LogicException;
use Rat\EasyBill\Contracts\WebhookSecretResolver;
use Rat\EasyBill\Events\WebhookReceived;
use Rat\EasyBill\Jobs\ProcessWebhook;

final class WebhookController
{
    /**
     * Authenticate an incoming webhook and process or enqueue its payload.
     * @param Request $request
     * @param null|string $account
     * @return Response
     */
    public function __invoke(Request $request, ?string $account = null): Response
    {
        $secret = $this->secret($account);
        $provided = $request->headers->all('X-Easybill-Secret');
        if (!$secret || trim($secret) === '' || count($provided) !== 1 || !hash_equals($secret, $provided[0])) {
            return new Response('', 403);
        }

        $event = $request->header('X-Easybill-Event', '');
        $delivery = $request->header('X-Easybill-Delivery', '');
        if (!preg_match('/^[a-zA-Z0-9_.-]{1,128}$/D', $event) || !preg_match('/^[0-9]{1,32}$/D', $delivery)) {
            return new Response('', 400);
        }

        $type = strtolower(trim(explode(';', $request->header('Content-Type', ''))[0]));
        if ($type === 'application/json') {
            $payload = json_decode($request->getContent(), true, 512, JSON_BIGINT_AS_STRING);
        } elseif ($type === 'application/x-www-form-urlencoded') {
            $payload = $request->request->all();
        } else {
            return new Response('', 415);
        }

        if (!is_array($payload) || !$payload) {
            return new Response('', 400);
        }

        $job = new ProcessWebhook(new WebhookReceived($event, $payload, $delivery, $account));
        if (config('easybill-sdk.webhook.queue.enabled', false)) {
            Bus::dispatch($job
                ->onConnection(config('easybill-sdk.webhook.queue.connection'))
                ->onQueue(config('easybill-sdk.webhook.queue.name', 'default')));
        } else {
            $job->handle();
        }

        return new Response('', 200);
    }

    /**
     * Resolve the webhook secret for the default endpoint or a named account.
     * @param null|string $account
     * @return null|string
     * @throws LogicException
     */
    private function secret(?string $account): ?string
    {
        $resolver = config('easybill-sdk.webhook.resolver');
        if ($resolver !== null) {
            $instance = app($resolver);
            if (!$instance instanceof WebhookSecretResolver) {
                throw new \LogicException('Invalid easybill webhook secret resolver.');
            }
            return $instance->resolve($account);
        }

        $secret = $account === null
            ? config('easybill-sdk.webhook.secret')
            : (config('easybill-sdk.webhook.accounts', [])[$account] ?? null);

        return is_string($secret) ? $secret : null;
    }
}
