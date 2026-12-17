<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentRecurringTargetType: string
{
    /**
     * Generate each recurrence as an invoice.
     */
    case INVOICE = 'INVOICE';

    /**
     * Generate each recurrence as a credit note.
     */
    case CREDIT = 'CREDIT';

    /**
     * Generate each recurrence as an order.
     */
    case ORDER = 'ORDER';

    /**
     * Generate each recurrence as a quotation.
     */
    case OFFER = 'OFFER';
}
