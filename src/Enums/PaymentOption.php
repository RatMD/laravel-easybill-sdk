<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PaymentOption: int
{
    /**
     * Always pays on time.
     */
    case ALWAYS_ON_TIME = 1;

    /**
     * Usually pays on time.
     */
    case MOSTLY_ON_TIME = 2;

    /**
     * Usually pays late.
     */
    case MOSTLY_LATE = 3;

    /**
     * Generally pays after the due date.
     */
    case GENERALLY_LATE = 5;
}
