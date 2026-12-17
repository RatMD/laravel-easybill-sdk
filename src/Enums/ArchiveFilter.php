<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum ArchiveFilter: string
{
    /**
     * Return documents outside the archive.
     */
    case VALUE_0 = '0';

    /**
     * Return archived documents only.
     */
    case VALUE_1 = '1';
}
