<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum WebhookContentType: string
{
    /**
     * Deliver webhook data as URL-encoded form fields.
     */
    case FORM = 'form';

    /**
     * Deliver webhook data as a JSON body.
     */
    case JSON = 'json';
}
