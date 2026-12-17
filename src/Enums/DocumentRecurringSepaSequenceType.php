<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentRecurringSepaSequenceType: string
{
    /**
     * First collection in a recurring series.
     */
    case FRST = 'FRST';

    /**
     * A single collection with no subsequent payments.
     */
    case OOFF = 'OOFF';

    /**
     * Last collection in a recurring series.
     */
    case FNAL = 'FNAL';

    /**
     * A subsequent collection in a recurring series.
     */
    case RCUR = 'RCUR';
}
