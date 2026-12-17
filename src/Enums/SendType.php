<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum SendType: string
{
    /**
     * Deliver by email.
     */
    case EMAIL = 'email';

    /**
     * Send by fax.
     */
    case FAX = 'fax';

    /**
     * Send a printed copy by post.
     */
    case POST = 'post';
}
