<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentDiscountType: string
{
    /**
     * Reduce the document total by a percentage.
     */
    case PERCENT = 'PERCENT';

    /**
     * Subtract a fixed amount from the document total.
     */
    case AMOUNT = 'AMOUNT';
}
