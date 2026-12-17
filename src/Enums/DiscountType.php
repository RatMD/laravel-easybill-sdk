<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DiscountType: string
{
    /**
     * Deduct a fixed amount from the total.
     */
    case AMOUNT = 'AMOUNT';

    /**
     * Deduct a percentage of the total.
     */
    case PERCENT = 'PERCENT';

    /**
     * Deduct the discount amount for each unit.
     */
    case QUANTITY = 'QUANTITY';

    /**
     * Replace the original price with the specified price.
     */
    case FIX = 'FIX';
}
