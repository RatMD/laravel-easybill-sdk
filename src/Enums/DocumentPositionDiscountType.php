<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentPositionDiscountType: string
{
    /**
     * Apply a percentage discount to the line.
     */
    case PERCENT = 'PERCENT';

    /**
     * Subtract a fixed amount from the line total.
     */
    case AMOUNT = 'AMOUNT';

    /**
     * Subtract the discount amount for each unit.
     */
    case QUANTITY = 'QUANTITY';

    /**
     * Set a replacement price for the item.
     */
    case FIX = 'FIX';
}
