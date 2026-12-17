<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DraftFilter: string
{
    /**
     * Exclude drafts from the results.
     */
    case VALUE_0 = '0';

    /**
     * Return draft documents only.
     */
    case VALUE_1 = '1';
}
