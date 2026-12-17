<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentType: string
{
    /**
     * Create an invoice.
     */
    case INVOICE = 'INVOICE';

    /**
     * Create a recurring document template.
     */
    case RECURRING = 'RECURRING';

    /**
     * Create a credit note.
     */
    case CREDIT = 'CREDIT';

    /**
     * Create a quotation.
     */
    case OFFER = 'OFFER';

    /**
     * Create a payment reminder.
     */
    case REMINDER = 'REMINDER';

    /**
     * Create a formal payment demand.
     */
    case DUNNING = 'DUNNING';

    /**
     * Create an invoice cancellation.
     */
    case STORNO = 'STORNO';

    /**
     * Create a credit note cancellation.
     */
    case STORNO_CREDIT = 'STORNO_CREDIT';

    /**
     * Create a delivery note.
     */
    case DELIVERY = 'DELIVERY';

    /**
     * Create a PDF document.
     */
    case PDF = 'PDF';

    /**
     * Create a charge document.
     */
    case CHARGE = 'CHARGE';

    /**
     * Create a charge confirmation.
     */
    case CHARGE_CONFIRM = 'CHARGE_CONFIRM';

    /**
     * Create a letter.
     */
    case LETTER = 'LETTER';

    /**
     * Create an order.
     */
    case ORDER = 'ORDER';

    /**
     * Create a pro forma invoice.
     */
    case PROFORMA_INVOICE = 'PROFORMA_INVOICE';

    /**
     * Create a pro forma invoice cancellation.
     */
    case STORNO_PROFORMA_INVOICE = 'STORNO_PROFORMA_INVOICE';
}
