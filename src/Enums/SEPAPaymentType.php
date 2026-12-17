<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum SEPAPaymentType: string
{
    /**
     * Collect funds by direct debit.
     */
    case DEBIT = 'DEBIT';

    /**
     * Transfer funds to the recipient.
     */
    case CREDIT = 'CREDIT';
}
