<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum IncomingDocumentStatus: string
{
    /**
     * The record is still editable.
     */
    case DRAFT = 'DRAFT';

    /**
     * The incoming document has been finalized.
     */
    case DONE = 'DONE';

    /**
     * The uploaded file is being processed.
     */
    case PROCESSING = 'PROCESSING';

    /**
     * The file is being prepared for processing.
     */
    case PREPARING = 'PREPARING';

    /**
     * Processing failed.
     */
    case ERROR = 'ERROR';

    /**
     * The file was flagged by the virus scanner.
     */
    case VIRUS = 'VIRUS';
}
