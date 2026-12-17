<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentCalcVatFrom: int
{
    /**
     * Calculate VAT from net unit prices.
     */
    case VALUE_0 = 0;

    /**
     * Calculate VAT from gross unit prices.
     */
    case VALUE_1 = 1;
}
