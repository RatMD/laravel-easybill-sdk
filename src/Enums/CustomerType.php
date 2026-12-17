<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum CustomerType: string
{
    /**
     * Assign a customer number if missing.
     */
    case CUSTOMER = 'CUSTOMER';

    /**
     * Assign a supplier number if missing.
     */
    case SUPPLIER = 'SUPPLIER';

    /**
     * Assign both customer and supplier numbers if missing.
     */
    case CUSTOMER_SUPPLIER = 'CUSTOMER,SUPPLIER';
}
