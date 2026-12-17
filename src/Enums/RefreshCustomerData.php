<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum RefreshCustomerData: string
{
    /**
     * Keep the customer details stored on the document.
     */
    case FALSE = 'false';

    /**
     * Reload customer details from the customer record.
     */
    case TRUE = 'true';
}
