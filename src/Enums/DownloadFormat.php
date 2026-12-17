<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum DownloadFormat: string
{
    /**
     * Request a PDF without specifying a format or version.
     */
    case PDF = 'application/pdf';

    /**
     * Request ZUGFeRD 1.0.0 PDF.
     */
    case ZUGFERD_1_0_0 = 'application/pdf;format=zugferd;version=1.0.0';

    /**
     * Request ZUGFeRD 2.1.1 PDF.
     */
    case ZUGFERD_2_1_1 = 'application/pdf;format=zugferd;version=2.1.1';

    /**
     * Request ZUGFeRD 2.2.0 PDF.
     */
    case ZUGFERD_2_2_0 = 'application/pdf;format=zugferd;version=2.2.0';

    /**
     * Request ZUGFeRD 2.4.0 PDF.
     */
    case ZUGFERD_2_4_0 = 'application/pdf;format=zugferd;version=2.4.0';

    /**
     * Request ZUGFeRD 2.5.0 PDF.
     */
    case ZUGFERD_2_5_0 = 'application/pdf;format=zugferd;version=2.5.0';

    /**
     * Request ZUGFeRD Extended 2.4.0 PDF.
     */
    case ZUGFERD_EXTENDED_2_4_0 = 'application/pdf;format=zugferd_extended;version=2.4.0';

    /**
     * Request ZUGFeRD Extended 2.5.0 PDF.
     */
    case ZUGFERD_EXTENDED_2_5_0 = 'application/pdf;format=zugferd_extended;version=2.5.0';

    /**
     * Request XRechnung 2.3.0 XML.
     */
    case XRECHNUNG_2_3_0 = 'application/xml;format=xrechnung;version=2.3.0';

    /**
     * Request XRechnung 3.0.1 XML.
     */
    case XRECHNUNG_3_0_1 = 'application/xml;format=xrechnung;version=3.0.1';
}
