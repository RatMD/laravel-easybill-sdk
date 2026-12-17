<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum ProjectBudgetNotifyFrequency: string
{
    /**
     * Notify whenever the budget threshold triggers.
     */
    case ALWAYS = 'ALWAYS';

    /**
     * Send a single budget notification.
     */
    case ONCE = 'ONCE';

    /**
     * Disable budget notifications.
     */
    case NEVER = 'NEVER';
}
