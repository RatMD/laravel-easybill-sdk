<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentStatus: string
{
    /**
     * The document has been accepted.
     */
    case ACCEPT = 'ACCEPT';

    /**
     * The document is complete.
     */
    case DONE = 'DONE';

    /**
     * The order uses drop shipping.
     */
    case DROPSHIPPING = 'DROPSHIPPING';

    /**
     * The document has been cancelled.
     */
    case CANCEL = 'CANCEL';
}
