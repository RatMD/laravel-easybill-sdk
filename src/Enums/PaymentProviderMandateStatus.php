<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PaymentProviderMandateStatus: string
{
    /**
     * The provider can use the mandate.
     */
    case VALID = 'valid';

    /**
     * The provider is processing the mandate.
     */
    case PENDING = 'pending';

    /**
     * The mandate cannot be used.
     */
    case INVALID = 'invalid';

    /**
     * The provider is revoking the mandate.
     */
    case REVOKING = 'revoking';
}
