<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum TaxOption: string
{
    /**
     * Non-taxable transaction with a third country.
     */
    case N_STB = 'nStb';

    /**
     * Non-taxable EU transaction with a VAT ID.
     */
    case N_STB_UST_ID = 'nStbUstID';

    /**
     * Non-taxable EU transaction without a VAT ID.
     */
    case N_STB_NONE_UST_ID = 'nStbNoneUstID';

    /**
     * Non-taxable internal transaction.
     */
    case N_STB_IM = 'nStbIm';

    /**
     * Apply the reverse charge procedure.
     */
    case REVERSE_CHARGE = 'revc';

    /**
     * Intra-Community supply.
     */
    case INTRA_COMMUNITY = 'IG';

    /**
     * Export delivery.
     */
    case EXPORT_DELIVERY = 'AL';

    /**
     * Other VAT exemption.
     */
    case TAX_FREE_OTHER = 'sStfr';

    /**
     * Apply standard VAT treatment.
     */
    case NONE = 'NULL';
}
