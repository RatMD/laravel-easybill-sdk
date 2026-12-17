<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PostSendType: string
{
    /**
     * Send by standard post.
     */
    case POST_SEND_TYPE_STANDARD = 'post_send_type_standard';

    /**
     * Send by registered mail.
     */
    case POST_SEND_TYPE_REGISTERED = 'post_send_type_registered';

    /**
     * Require personal delivery to the addressee.
     */
    case POST_SEND_TYPE_REGISTERED_AND_PERSONAL = 'post_send_type_registered_and_personal';

    /**
     * Request a return receipt for registered mail.
     */
    case POST_SEND_TYPE_REGISTERED_AND_RECEIPT = 'post_send_type_registered_and_receipt';

    /**
     * Record delivery to the mailbox.
     */
    case POST_SEND_TYPE_REGISTERED_THROWIN = 'post_send_type_registered_throwin';

    /**
     * Send by priority post.
     */
    case POST_SEND_TYPE_PRIO = 'post_send_type_prio';
}
