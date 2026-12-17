<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentPaymentLinkLocale: string
{
    /**
     * Display the payment link text in German.
     */
    case DE = 'de';

    /**
     * Display the payment link text in English.
     */
    case EN = 'en';
}
