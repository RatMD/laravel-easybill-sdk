<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentRecurringStatus: string
{
    /**
     * The schedule is active.
     */
    case RUNNING = 'RUNNING';

    /**
     * Generation is temporarily paused.
     */
    case PAUSE = 'PAUSE';

    /**
     * Generation has stopped.
     */
    case STOP = 'STOP';

    /**
     * The schedule is waiting to run.
     */
    case WAITING = 'WAITING';
}
