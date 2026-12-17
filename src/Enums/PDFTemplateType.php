<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PDFTemplateType: string
{
    /**
     * Select templates for an invoice.
     */
    case INVOICE = 'INVOICE';

    /**
     * Select templates for a pro forma invoice.
     */
    case PROFORMA_INVOICE = 'PROFORMA_INVOICE';

    /**
     * Select templates for a pro forma invoice cancellation.
     */
    case STORNO_PROFORMA_INVOICE = 'STORNO_PROFORMA_INVOICE';

    /**
     * Select templates for a quotation.
     */
    case OFFER = 'OFFER';

    /**
     * Select templates for a credit note.
     */
    case CREDIT = 'CREDIT';

    /**
     * Select templates for an invoice cancellation.
     */
    case STORNO = 'STORNO';

    /**
     * Select templates for a credit note cancellation.
     */
    case STORNO_CREDIT = 'STORNO_CREDIT';

    /**
     * Select templates for a charge document.
     */
    case CHARGE = 'CHARGE';

    /**
     * Select templates for a charge confirmation.
     */
    case CHARGE_CONFIRM = 'CHARGE_CONFIRM';

    /**
     * Select templates for a formal payment demand.
     */
    case DUNNING = 'DUNNING';

    /**
     * Select templates for a payment reminder.
     */
    case REMINDER = 'REMINDER';

    /**
     * Select templates for a delivery note.
     */
    case DELIVERY = 'DELIVERY';

    /**
     * Select templates for a letter.
     */
    case LETTER = 'LETTER';

    /**
     * Select templates for an order.
     */
    case ORDER = 'ORDER';
}
