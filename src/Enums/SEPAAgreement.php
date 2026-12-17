<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum SEPAAgreement: string
{
    /**
     * A SEPA Core Direct Debit mandate.
     */
    case BASIC = 'BASIC';

    /**
     * A legacy COR1 direct debit mandate.
     * @deprecated Use BASIC instead.
     */
    case COR1 = 'COR1';

    /**
     * A business-to-business direct debit mandate.
     */
    case COMPANY = 'COMPANY';

    /**
     * No mandate has been issued.
     */
    case NONE = 'NULL';
}
