<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum CashDiscountType: string
{
    /**
     * Express the early payment discount as a percentage.
     */
    case PERCENT = 'PERCENT';

    /**
     * Deduct a fixed amount for early payment.
     */
    case AMOUNT = 'AMOUNT';
}
