<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentVatOption: string
{
    /**
     * Apply standard VAT treatment.
     */
    case NONE = 'NULL';

    /**
     * Non-taxable transaction with a third country.
     */
    case NSTB = 'nStb';

    /**
     * Non-taxable EU transaction with a VAT ID.
     */
    case NSTBUSTID = 'nStbUstID';

    /**
     * Non-taxable EU transaction without a VAT ID.
     */
    case NSTBNONEUSTID = 'nStbNoneUstID';

    /**
     * Non-taxable internal transaction.
     */
    case NSTBIM = 'nStbIm';

    /**
     * Apply the reverse charge procedure.
     */
    case REVC = 'revc';

    /**
     * Intra-Community supply.
     */
    case IG = 'IG';

    /**
     * Export delivery.
     */
    case AL = 'AL';

    /**
     * Other VAT exemption.
     */
    case SSTFR = 'sStfr';

    /**
     * Apply the small business VAT scheme.
     */
    case SMALLBUSINESS = 'smallBusiness';
}
