<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentPositionItemType: string
{
    /**
     * The line represents a product.
     */
    case PRODUCT = 'PRODUCT';

    /**
     * The line represents a service.
     */
    case SERVICE = 'SERVICE';

    /**
     * The line has no assigned item type.
     */
    case UNDEFINED = 'UNDEFINED';
}
