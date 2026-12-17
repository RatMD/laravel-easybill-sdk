<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum LoginType: string
{
    /**
     * An administrator account.
     */
    case ADMIN = 'ADMIN';

    /**
     * An assistant account.
     */
    case ASSISTANT = 'ASSISTANT';
}
