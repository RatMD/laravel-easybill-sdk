<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum ContactType: string
{
    /**
     * Filter contacts by their customer role.
     */
    case CUSTOMER = 'CUSTOMER';

    /**
     * Filter contacts by their supplier role.
     */
    case SUPPLIER = 'SUPPLIER';
}
