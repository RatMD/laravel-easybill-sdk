<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum TaskPriority: string
{
    /**
     * The task has low priority.
     */
    case LOW = 'LOW';

    /**
     * The task has normal priority.
     */
    case NORMAL = 'NORMAL';

    /**
     * The task has high priority.
     */
    case HIGH = 'HIGH';
}
