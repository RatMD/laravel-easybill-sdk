<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentTargetType: string
{
    /**
     * Convert the source document into a formal payment demand.
     */
    case DUNNING = 'DUNNING';

    /**
     * Convert the source document into a payment reminder.
     */
    case REMINDER = 'REMINDER';

    /**
     * Convert the source document into a charge confirmation.
     */
    case CHARGE_CONFIRM = 'CHARGE_CONFIRM';

    /**
     * Convert the source document into a charge document.
     */
    case CHARGE = 'CHARGE';

    /**
     * Convert the source document into a credit note.
     */
    case CREDIT = 'CREDIT';

    /**
     * Convert the source document into a delivery note.
     */
    case DELIVERY = 'DELIVERY';

    /**
     * Convert the source document into an invoice.
     */
    case INVOICE = 'INVOICE';

    /**
     * Convert the source document into an order.
     */
    case ORDER = 'ORDER';
}
