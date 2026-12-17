<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PositionStockLimitNotifyFrequency: string
{
    /**
     * Send a notification each time the stock limit triggers.
     */
    case ALWAYS = 'ALWAYS';

    /**
     * Send a single stock limit notification.
     */
    case ONCE = 'ONCE';
}
