<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PositionType: string
{
    /**
     * A physical product.
     */
    case PRODUCT = 'PRODUCT';

    /**
     * A service offered to customers.
     */
    case SERVICE = 'SERVICE';

    /**
     * Reusable text for a document.
     */
    case TEXT = 'TEXT';
}
