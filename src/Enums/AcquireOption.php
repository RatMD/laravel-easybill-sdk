<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum AcquireOption: int
{
    /**
     * Referred by an existing customer.
     */
    case CUSTOMER_RECOMMENDATION = 1;

    /**
     * Responded to a newspaper advertisement.
     */
    case NEWSPAPER_AD = 2;

    /**
     * Acquired through direct outreach.
     */
    case OWN_ACQUISITION = 3;

    /**
     * Referred by an employee.
     */
    case EMPLOYEE_ACQUISITION = 4;

    /**
     * Found the business through Google.
     */
    case GOOGLE = 5;

    /**
     * Found the business in the Yellow Pages.
     */
    case YELLOW_PAGES = 6;

    /**
     * Discovered the business on a free online platform.
     */
    case FREE_INTERNET_PLATFORM = 7;

    /**
     * Discovered the business on a paid online platform.
     */
    case PAID_INTERNET_PLATFORM = 8;
}
