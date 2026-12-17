<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentRecurringFrequency: string
{
    /**
     * Repeat at daily intervals.
     */
    case DAILY = 'DAILY';

    /**
     * Repeat at weekly intervals.
     */
    case WEEKLY = 'WEEKLY';

    /**
     * Repeat at monthly intervals.
     */
    case MONTHLY = 'MONTHLY';

    /**
     * Repeat at yearly intervals.
     */
    case YEARLY = 'YEARLY';
}
