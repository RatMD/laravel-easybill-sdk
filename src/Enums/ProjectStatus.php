<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum ProjectStatus: string
{
    /**
     * The project is open for work.
     */
    case OPEN = 'OPEN';

    /**
     * The project has been completed.
     */
    case DONE = 'DONE';

    /**
     * The project has been cancelled.
     */
    case CANCEL = 'CANCEL';
}
