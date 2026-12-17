<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentRecurringFrequencySpecial: string
{
    /**
     * Schedule generation for the last day of the month.
     */
    case LASTDAYOFMONTH = 'LASTDAYOFMONTH';
}
