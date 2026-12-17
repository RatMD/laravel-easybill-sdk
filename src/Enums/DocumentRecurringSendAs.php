<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentRecurringSendAs: string
{
    /**
     * Deliver by email.
     */
    case EMAIL = 'EMAIL';

    /**
     * Send by fax.
     */
    case FAX = 'FAX';

    /**
     * Send a printed copy by post.
     */
    case POST = 'POST';
}
