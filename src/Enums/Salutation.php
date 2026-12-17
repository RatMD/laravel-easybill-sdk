<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum Salutation: int
{
    /**
     * Omit the salutation.
     */
    case NONE = 0;

    /**
     * Address the recipient as Mr.
     */
    case MR = 1;

    /**
     * Address the recipient as Mrs.
     */
    case MRS = 2;

    /**
     * Address a company.
     */
    case COMPANY = 3;

    /**
     * Address both recipients as Mr and Mrs.
     */
    case MR_AND_MRS = 4;

    /**
     * Address a married couple.
     */
    case MARRIED_COUPLE = 5;

    /**
     * Address a family.
     */
    case FAMILY = 6;
}
