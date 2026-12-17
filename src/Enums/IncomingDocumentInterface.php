<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum IncomingDocumentInterface: string
{
    /**
     * Entered manually in easybill.
     */
    case MANUAL = 'MANUAL';

    /**
     * Received by email.
     */
    case EMAIL = 'EMAIL';

    /**
     * Received through a file upload.
     */
    case UPLOAD = 'UPLOAD';
}
