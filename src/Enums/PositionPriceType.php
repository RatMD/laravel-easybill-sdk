<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PositionPriceType: string
{
    /**
     * Unit prices include VAT.
     */
    case BRUTTO = 'BRUTTO';

    /**
     * Unit prices exclude VAT.
     */
    case NETTO = 'NETTO';
}
