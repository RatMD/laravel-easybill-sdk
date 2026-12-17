<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum ServiceDateType: string
{
    /**
     * Use the invoice date as the date of supply.
     */
    case DEFAULT = 'DEFAULT';

    /**
     * Specify when the service was performed.
     */
    case SERVICE = 'SERVICE';

    /**
     * Specify when the goods were delivered.
     */
    case DELIVERY = 'DELIVERY';
}
