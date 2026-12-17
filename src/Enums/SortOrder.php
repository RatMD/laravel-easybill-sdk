<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum SortOrder: string
{
    /**
     * Sort results in ascending order.
     */
    case ASC = 'ASC';

    /**
     * Sort results in descending order.
     */
    case DESC = 'DESC';
}
