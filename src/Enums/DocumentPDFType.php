<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DocumentPDFType: string
{
    /**
     * Use the standard PDF format.
     */
    case DEFAULT = 'default';

    /**
     * Let easybill select the document format.
     */
    case AUTO = 'auto';

    /**
     * ZUGFeRD 2.5 PDF with the EN 16931 profile.
     */
    case ZUGFERD_2_5_EN16931 = 'zugferd2_5_en16931';

    /**
     * ZUGFeRD 2.5 PDF with the Extended profile.
     */
    case ZUGFERD_2_5_EXTENDED = 'zugferd2_5_extended';

    /**
     * ZUGFeRD 1 PDF.
     */
    case ZUGFERD_1 = 'zugferd1';

    /**
     * ZUGFeRD 2.2 PDF.
     */
    case ZUGFERD_2_2 = 'zugferd2_2';

    /**
     * Alias for the ZUGFeRD 2.4 EN 16931 format.
     */
    public const ZUGFERD_2_4_EN16931 = self::ZUGFERD_2_2_4_EN16931;

    /**
     * Alias for the ZUGFeRD 2.4 Extended format.
     */
    public const ZUGFERD_2_4_EXTENDED = self::ZUGFERD_2_2_4_EXTENDED;

    /**
     * ZUGFeRD 2.4 PDF with the EN 16931 profile.
     */
    case ZUGFERD_2_2_4_EN16931 = 'zugferd2_4_en16931';

    /**
     * ZUGFeRD 2.4 PDF with the Extended profile.
     */
    case ZUGFERD_2_2_4_EXTENDED = 'zugferd2_4_extended';

    /**
     * XRechnung 2.1 XML file.
     */
    case XRECHNUNG_2_1_XML = 'xrechnung2_1_xml';

    /**
     * XRechnung 2.2 XML file.
     */
    case XRECHNUNG_2_2_XML = 'xrechnung2_2_xml';

    /**
     * XRechnung 2.3 XML file.
     */
    case XRECHNUNG_2_3_XML = 'xrechnung2_3_xml';

    /**
     * XRechnung 3.0 XML file.
     */
    case XRECHNUNG_3_0_XML = 'xrechnung3_0_xml';
}
