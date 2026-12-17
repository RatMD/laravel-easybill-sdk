<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentRecurringPaidDateOption: string
{
    /**
     * Use the creation date as the payment date.
     */
    case CREATED_DATE = 'created_date';

    /**
     * Use the due date as the payment date.
     */
    case DUE_DATE = 'due_date';

    /**
     * Move a weekend creation date to the following Monday for payment.
     */
    case NEXT_VALID_DATE = 'next_valid_date';
}
