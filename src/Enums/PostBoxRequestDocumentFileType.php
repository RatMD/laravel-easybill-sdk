<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum PostBoxRequestDocumentFileType: string
{
    /**
     * Use the standard PDF format.
     */
    case DEFAULT = 'default';

    /**
     * Generate the PDF without letterhead or stationery.
     */
    case DEFAULT_WITHOUT_STATIONERY = 'default_without_stationery';

    /**
     * Let easybill select the document format.
     */
    case AUTO = 'auto';

    /**
     * ZUGFeRD 1 PDF.
     */
    case ZUGFERD1 = 'zugferd1';

    /**
     * ZUGFeRD 2.2 PDF.
     */
    case ZUGFERD2_2 = 'zugferd2_2';

    /**
     * ZUGFeRD 2.4 PDF with the EN 16931 profile.
     */
    case ZUGFERD2_4_EN16931 = 'zugferd2_4_en16931';

    /**
     * ZUGFeRD 2.4 PDF with the Extended profile.
     */
    case ZUGFERD2_4_EXTENDED = 'zugferd2_4_extended';

    /**
     * ZUGFeRD 2.5 PDF with the EN 16931 profile.
     */
    case ZUGFERD2_5_EN16931 = 'zugferd2_5_en16931';

    /**
     * ZUGFeRD 2.5 PDF with the Extended profile.
     */
    case ZUGFERD2_5_EXTENDED = 'zugferd2_5_extended';

    /**
     * XRechnung electronic invoice.
     */
    case XRECHNUNG = 'xrechnung';

    /**
     * XRechnung 2.2 XML file.
     */
    case XRECHNUNG2_2_XML = 'xrechnung2_2_xml';

    /**
     * XRechnung 2.3 XML file.
     */
    case XRECHNUNG2_3_XML = 'xrechnung2_3_xml';

    /**
     * XRechnung 3.0 XML file.
     */
    case XRECHNUNG3_0_XML = 'xrechnung3_0_xml';
}
