<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum TaskStatus: string
{
    /**
     * The task is waiting to start.
     */
    case WAITING = 'WAITING';

    /**
     * Work on the task is in progress.
     */
    case PROCESSING = 'PROCESSING';

    /**
     * The task has been completed.
     */
    case DONE = 'DONE';

    /**
     * The task has been cancelled.
     */
    case CANCEL = 'CANCEL';
}
