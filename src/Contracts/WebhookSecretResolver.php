<?php declare(strict_types=1);

namespace Rat\EasyBill\Contracts;

interface WebhookSecretResolver
{
    /**
     * Return null for an unknown account. Null input denotes the default route.
     * @param null|string $account
     * @return null|string
     */
    public function resolve(?string $account): ?string;
}
