<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PostBoxType: string
{
    /**
     * Send by fax.
     */
    case FAX = 'FAX';

    /**
     * Deliver by email.
     */
    case EMAIL = 'EMAIL';

    /**
     * Send a printed copy by post.
     */
    case POST = 'POST';
}
