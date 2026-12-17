<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentAnonymizeStatus: string
{
    /**
     * The document retains its identifying data.
     */
    case NOT_ANONYMIZED = 'NOT_ANONYMIZED';

    /**
     * The document has been anonymized.
     */
    case ANONYMIZED = 'ANONYMIZED';
}
