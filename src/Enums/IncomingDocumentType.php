<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum IncomingDocumentType: string
{
    /**
     * An invoice from a supplier.
     */
    case INVOICE = 'INVOICE';

    /**
     * A credit note from a supplier.
     */
    case CREDIT_NOTE = 'CREDIT_NOTE';
}
