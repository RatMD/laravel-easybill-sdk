<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentRecurringSepaLocalInstrument: string
{
    /**
     * Use the SEPA Core Direct Debit scheme.
     */
    case CORE = 'CORE';

    /**
     * Use the legacy COR1 direct debit scheme.
     * @deprecated Use CORE instead.
     */
    case COR1 = 'COR1';

    /**
     * Use the SEPA business-to-business direct debit scheme.
     */
    case B2B = 'B2B';
}
