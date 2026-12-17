<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PositionStock: string
{
    /**
     * Track inventory for this position.
     */
    case YES = 'YES';

    /**
     * Disable inventory tracking for this position.
     */
    case NO = 'NO';
}
