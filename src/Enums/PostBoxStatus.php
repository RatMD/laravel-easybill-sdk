<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PostBoxStatus: string
{
    /**
     * Delivery is queued.
     */
    case WAITING = 'WAITING';

    /**
     * The message is being prepared.
     */
    case PREPARE = 'PREPARE';

    /**
     * Delivery failed.
     */
    case ERROR = 'ERROR';

    /**
     * Delivery succeeded.
     */
    case OK = 'OK';

    /**
     * Delivery is in progress.
     */
    case PROCESSING = 'PROCESSING';
}
