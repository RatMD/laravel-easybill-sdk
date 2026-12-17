<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentPositionCostPriceChargeType: string
{
    /**
     * Calculate the markup as a percentage of cost.
     */
    case PERCENT = 'PERCENT';

    /**
     * Add a fixed amount to the cost price.
     */
    case AMOUNT = 'AMOUNT';
}
