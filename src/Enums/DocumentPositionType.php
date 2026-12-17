<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentPositionType: string
{
    /**
     * Include the line in the document total.
     */
    case POSITION = 'POSITION';

    /**
     * Display a line without including it in the total.
     */
    case POSITION_NOCALC = 'POSITION_NOCALC';

    /**
     * Insert a text-only line.
     */
    case TEXT = 'TEXT';
}
