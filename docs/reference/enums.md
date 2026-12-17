# Enums

Import cases from `Rat\EasyBill\Enums`. Pass a backed enum directly in a resource query or JSON body. The SDK sends its backing value.

~~~php
use Rat\EasyBill\Enums\DocumentType;

$type = DocumentType::INVOICE;
~~~

## AcquireOption

| PHP case | API value |
| --- | --- |
| `CUSTOMER_RECOMMENDATION` | `1` |
| `NEWSPAPER_AD` | `2` |
| `OWN_ACQUISITION` | `3` |
| `EMPLOYEE_ACQUISITION` | `4` |
| `GOOGLE` | `5` |
| `YELLOW_PAGES` | `6` |
| `FREE_INTERNET_PLATFORM` | `7` |
| `PAID_INTERNET_PLATFORM` | `8` |

## ArchiveFilter

| PHP case | API value |
| --- | --- |
| `VALUE_0` | `0` |
| `VALUE_1` | `1` |

## CashDiscountType

| PHP case | API value |
| --- | --- |
| `PERCENT` | `PERCENT` |
| `AMOUNT` | `AMOUNT` |

## ContactType

| PHP case | API value |
| --- | --- |
| `CUSTOMER` | `CUSTOMER` |
| `SUPPLIER` | `SUPPLIER` |

## CustomerType

| PHP case | API value |
| --- | --- |
| `CUSTOMER` | `CUSTOMER` |
| `SUPPLIER` | `SUPPLIER` |
| `CUSTOMER_SUPPLIER` | `CUSTOMER,SUPPLIER` |

## DiscountType

| PHP case | API value |
| --- | --- |
| `AMOUNT` | `AMOUNT` |
| `PERCENT` | `PERCENT` |
| `QUANTITY` | `QUANTITY` |
| `FIX` | `FIX` |

## DocumentAnonymizeStatus

| PHP case | API value |
| --- | --- |
| `NOT_ANONYMIZED` | `NOT_ANONYMIZED` |
| `ANONYMIZED` | `ANONYMIZED` |

## DocumentCalcVatFrom

| PHP case | API value |
| --- | --- |
| `VALUE_0` | `0` |
| `VALUE_1` | `1` |

## DocumentDiscountType

| PHP case | API value |
| --- | --- |
| `PERCENT` | `PERCENT` |
| `AMOUNT` | `AMOUNT` |

## DocumentPaymentLinkLocale

| PHP case | API value |
| --- | --- |
| `DE` | `de` |
| `EN` | `en` |

## DocumentPDFType

| PHP case | API value |
| --- | --- |
| `DEFAULT` | `default` |
| `AUTO` | `auto` |
| `ZUGFERD_2_5_EN16931` | `zugferd2_5_en16931` |
| `ZUGFERD_2_5_EXTENDED` | `zugferd2_5_extended` |
| `ZUGFERD_1` | `zugferd1` |
| `ZUGFERD_2_2` | `zugferd2_2` |
| `ZUGFERD_2_2_4_EN16931` | `zugferd2_4_en16931` |
| `ZUGFERD_2_2_4_EXTENDED` | `zugferd2_4_extended` |
| `XRECHNUNG_2_1_XML` | `xrechnung2_1_xml` |
| `XRECHNUNG_2_2_XML` | `xrechnung2_2_xml` |
| `XRECHNUNG_2_3_XML` | `xrechnung2_3_xml` |
| `XRECHNUNG_3_0_XML` | `xrechnung3_0_xml` |

## DocumentPositionCostPriceChargeType

| PHP case | API value |
| --- | --- |
| `PERCENT` | `PERCENT` |
| `AMOUNT` | `AMOUNT` |

## DocumentPositionDiscountType

| PHP case | API value |
| --- | --- |
| `PERCENT` | `PERCENT` |
| `AMOUNT` | `AMOUNT` |
| `QUANTITY` | `QUANTITY` |
| `FIX` | `FIX` |

## DocumentPositionItemType

| PHP case | API value |
| --- | --- |
| `PRODUCT` | `PRODUCT` |
| `SERVICE` | `SERVICE` |
| `UNDEFINED` | `UNDEFINED` |

## DocumentPositionType

| PHP case | API value |
| --- | --- |
| `POSITION` | `POSITION` |
| `POSITION_NOCALC` | `POSITION_NOCALC` |
| `TEXT` | `TEXT` |

## DocumentRecurringFrequency

| PHP case | API value |
| --- | --- |
| `DAILY` | `DAILY` |
| `WEEKLY` | `WEEKLY` |
| `MONTHLY` | `MONTHLY` |
| `YEARLY` | `YEARLY` |

## DocumentRecurringFrequencySpecial

| PHP case | API value |
| --- | --- |
| `LASTDAYOFMONTH` | `LASTDAYOFMONTH` |

## DocumentRecurringPaidDateOption

| PHP case | API value |
| --- | --- |
| `CREATED_DATE` | `created_date` |
| `DUE_DATE` | `due_date` |
| `NEXT_VALID_DATE` | `next_valid_date` |

## DocumentRecurringSendAs

| PHP case | API value |
| --- | --- |
| `EMAIL` | `EMAIL` |
| `FAX` | `FAX` |
| `POST` | `POST` |

## DocumentRecurringSepaLocalInstrument

| PHP case | API value |
| --- | --- |
| `CORE` | `CORE` |
| `COR1` | `COR1` |
| `B2B` | `B2B` |

## DocumentRecurringSepaSequenceType

| PHP case | API value |
| --- | --- |
| `FRST` | `FRST` |
| `OOFF` | `OOFF` |
| `FNAL` | `FNAL` |
| `RCUR` | `RCUR` |

## DocumentRecurringStatus

| PHP case | API value |
| --- | --- |
| `RUNNING` | `RUNNING` |
| `PAUSE` | `PAUSE` |
| `STOP` | `STOP` |
| `WAITING` | `WAITING` |

## DocumentRecurringTargetType

| PHP case | API value |
| --- | --- |
| `INVOICE` | `INVOICE` |
| `CREDIT` | `CREDIT` |
| `ORDER` | `ORDER` |
| `OFFER` | `OFFER` |

## DocumentStatus

| PHP case | API value |
| --- | --- |
| `ACCEPT` | `ACCEPT` |
| `DONE` | `DONE` |
| `DROPSHIPPING` | `DROPSHIPPING` |
| `CANCEL` | `CANCEL` |

## DocumentTargetType

| PHP case | API value |
| --- | --- |
| `DUNNING` | `DUNNING` |
| `REMINDER` | `REMINDER` |
| `CHARGE_CONFIRM` | `CHARGE_CONFIRM` |
| `CHARGE` | `CHARGE` |
| `CREDIT` | `CREDIT` |
| `DELIVERY` | `DELIVERY` |
| `INVOICE` | `INVOICE` |
| `ORDER` | `ORDER` |

## DocumentType

| PHP case | API value |
| --- | --- |
| `INVOICE` | `INVOICE` |
| `RECURRING` | `RECURRING` |
| `CREDIT` | `CREDIT` |
| `OFFER` | `OFFER` |
| `REMINDER` | `REMINDER` |
| `DUNNING` | `DUNNING` |
| `STORNO` | `STORNO` |
| `STORNO_CREDIT` | `STORNO_CREDIT` |
| `DELIVERY` | `DELIVERY` |
| `PDF` | `PDF` |
| `CHARGE` | `CHARGE` |
| `CHARGE_CONFIRM` | `CHARGE_CONFIRM` |
| `LETTER` | `LETTER` |
| `ORDER` | `ORDER` |
| `PROFORMA_INVOICE` | `PROFORMA_INVOICE` |
| `STORNO_PROFORMA_INVOICE` | `STORNO_PROFORMA_INVOICE` |

## DocumentVatOption

| PHP case | API value |
| --- | --- |
| `NONE` | `NULL` |
| `NSTB` | `nStb` |
| `NSTBUSTID` | `nStbUstID` |
| `NSTBNONEUSTID` | `nStbNoneUstID` |
| `NSTBIM` | `nStbIm` |
| `REVC` | `revc` |
| `IG` | `IG` |
| `AL` | `AL` |
| `SSTFR` | `sStfr` |
| `SMALLBUSINESS` | `smallBusiness` |

## DocumentVersionItemType

| PHP case | API value |
| --- | --- |
| `DEFAULT` | `default` |
| `DEFAULT_WITHOUT_STATIONERY` | `default_without_stationery` |
| `XRECHNUNG2_2_XML` | `xrechnung2_2_xml` |
| `XRECHNUNG2_3_XML` | `xrechnung2_3_xml` |
| `XRECHNUNG3_0_XML` | `xrechnung3_0_xml` |
| `ZUGFERD1` | `zugferd1` |
| `ZUGFERD2_2` | `zugferd2_2` |
| `ZUGFERD2_4_EN16931` | `zugferd2_4_en16931` |
| `ZUGFERD2_4_EXTENDED` | `zugferd2_4_extended` |
| `ZUGFERD2_5_EN16931` | `zugferd2_5_en16931` |
| `ZUGFERD2_5_EXTENDED` | `zugferd2_5_extended` |

## DownloadFormat

| PHP case | API value |
| --- | --- |
| `PDF` | `application/pdf` |
| `ZUGFERD_1_0_0` | `application/pdf` |
| `ZUGFERD_2_1_1` | `application/pdf` |
| `ZUGFERD_2_2_0` | `application/pdf` |
| `ZUGFERD_2_4_0` | `application/pdf` |
| `ZUGFERD_2_5_0` | `application/pdf` |
| `ZUGFERD_EXTENDED_2_4_0` | `application/pdf` |
| `ZUGFERD_EXTENDED_2_5_0` | `application/pdf` |
| `XRECHNUNG_2_3_0` | `application/xml` |
| `XRECHNUNG_3_0_1` | `application/xml` |

## DraftFilter

| PHP case | API value |
| --- | --- |
| `VALUE_0` | `0` |
| `VALUE_1` | `1` |

## FileFormatConfigType

| PHP case | API value |
| --- | --- |
| `DEFAULT` | `default` |
| `DEFAULT_WITHOUT_STATIONERY` | `default_without_stationery` |
| `ZUGFERD1` | `zugferd1` |
| `ZUGFERD2_2` | `zugferd2_2` |
| `ZUGFERD2_4_EN16931` | `zugferd2_4_en16931` |
| `ZUGFERD2_4_EXTENDED` | `zugferd2_4_extended` |
| `ZUGFERD2_5_EN16931` | `zugferd2_5_en16931` |
| `ZUGFERD2_5_EXTENDED` | `zugferd2_5_extended` |
| `XRECHNUNG2_2_XML` | `xrechnung2_2_xml` |
| `XRECHNUNG2_3_XML` | `xrechnung2_3_xml` |
| `XRECHNUNG3_0_XML` | `xrechnung3_0_xml` |

## HTTPMethod

| PHP case | API value |
| --- | --- |
| `OPTIONS` | `OPTIONS` |
| `GET` | `GET` |
| `PATCH` | `PATCH` |
| `POST` | `POST` |
| `PUT` | `PUT` |
| `DELETE` | `DELETE` |

## IncomingDocumentInterface

| PHP case | API value |
| --- | --- |
| `MANUAL` | `MANUAL` |
| `EMAIL` | `EMAIL` |
| `UPLOAD` | `UPLOAD` |

## IncomingDocumentStatus

| PHP case | API value |
| --- | --- |
| `DRAFT` | `DRAFT` |
| `DONE` | `DONE` |
| `PROCESSING` | `PROCESSING` |
| `PREPARING` | `PREPARING` |
| `ERROR` | `ERROR` |
| `VIRUS` | `VIRUS` |

## IncomingDocumentType

| PHP case | API value |
| --- | --- |
| `INVOICE` | `INVOICE` |
| `CREDIT_NOTE` | `CREDIT_NOTE` |

## LoginType

| PHP case | API value |
| --- | --- |
| `ADMIN` | `ADMIN` |
| `ASSISTANT` | `ASSISTANT` |

## PaymentOption

| PHP case | API value |
| --- | --- |
| `ALWAYS_ON_TIME` | `1` |
| `MOSTLY_ON_TIME` | `2` |
| `MOSTLY_LATE` | `3` |
| `GENERALLY_LATE` | `5` |

## PaymentProviderMandateStatus

| PHP case | API value |
| --- | --- |
| `VALID` | `valid` |
| `PENDING` | `pending` |
| `INVALID` | `invalid` |
| `REVOKING` | `revoking` |

## PDFTemplateType

| PHP case | API value |
| --- | --- |
| `INVOICE` | `INVOICE` |
| `PROFORMA_INVOICE` | `PROFORMA_INVOICE` |
| `STORNO_PROFORMA_INVOICE` | `STORNO_PROFORMA_INVOICE` |
| `OFFER` | `OFFER` |
| `CREDIT` | `CREDIT` |
| `STORNO` | `STORNO` |
| `STORNO_CREDIT` | `STORNO_CREDIT` |
| `CHARGE` | `CHARGE` |
| `CHARGE_CONFIRM` | `CHARGE_CONFIRM` |
| `DUNNING` | `DUNNING` |
| `REMINDER` | `REMINDER` |
| `DELIVERY` | `DELIVERY` |
| `LETTER` | `LETTER` |
| `ORDER` | `ORDER` |

## PositionPriceType

| PHP case | API value |
| --- | --- |
| `BRUTTO` | `BRUTTO` |
| `NETTO` | `NETTO` |

## PositionStock

| PHP case | API value |
| --- | --- |
| `YES` | `YES` |
| `NO` | `NO` |

## PositionStockLimitNotifyFrequency

| PHP case | API value |
| --- | --- |
| `ALWAYS` | `ALWAYS` |
| `ONCE` | `ONCE` |

## PositionType

| PHP case | API value |
| --- | --- |
| `PRODUCT` | `PRODUCT` |
| `SERVICE` | `SERVICE` |
| `TEXT` | `TEXT` |

## PostBoxDocumentFileType

| PHP case | API value |
| --- | --- |
| `DEFAULT` | `default` |
| `DEFAULT_WITHOUT_STATIONERY` | `default_without_stationery` |
| `ZUGFERD1` | `zugferd1` |
| `ZUGFERD2_2` | `zugferd2_2` |
| `ZUGFERD2_4_EN16931` | `zugferd2_4_en16931` |
| `ZUGFERD2_4_EXTENDED` | `zugferd2_4_extended` |
| `ZUGFERD2_5_EN16931` | `zugferd2_5_en16931` |
| `ZUGFERD2_5_EXTENDED` | `zugferd2_5_extended` |
| `XRECHNUNG` | `xrechnung` |
| `XRECHNUNG_XML` | `xrechnung_xml` |
| `XRECHNUNG2_2_XML` | `xrechnung2_2_xml` |
| `XRECHNUNG2_3_XML` | `xrechnung2_3_xml` |
| `XRECHNUNG3_0_XML` | `xrechnung3_0_xml` |

## PostBoxRequestDocumentFileType

| PHP case | API value |
| --- | --- |
| `DEFAULT` | `default` |
| `DEFAULT_WITHOUT_STATIONERY` | `default_without_stationery` |
| `AUTO` | `auto` |
| `ZUGFERD1` | `zugferd1` |
| `ZUGFERD2_2` | `zugferd2_2` |
| `ZUGFERD2_4_EN16931` | `zugferd2_4_en16931` |
| `ZUGFERD2_4_EXTENDED` | `zugferd2_4_extended` |
| `ZUGFERD2_5_EN16931` | `zugferd2_5_en16931` |
| `ZUGFERD2_5_EXTENDED` | `zugferd2_5_extended` |
| `XRECHNUNG` | `xrechnung` |
| `XRECHNUNG2_2_XML` | `xrechnung2_2_xml` |
| `XRECHNUNG2_3_XML` | `xrechnung2_3_xml` |
| `XRECHNUNG3_0_XML` | `xrechnung3_0_xml` |

## PostBoxStatus

| PHP case | API value |
| --- | --- |
| `WAITING` | `WAITING` |
| `PREPARE` | `PREPARE` |
| `ERROR` | `ERROR` |
| `OK` | `OK` |
| `PROCESSING` | `PROCESSING` |

## PostBoxType

| PHP case | API value |
| --- | --- |
| `FAX` | `FAX` |
| `EMAIL` | `EMAIL` |
| `POST` | `POST` |

## PostSendRequestType

| PHP case | API value |
| --- | --- |
| `POST_SEND_TYPE_STANDARD` | `post_send_type_standard` |
| `POST_SEND_TYPE_REGISTERED` | `post_send_type_registered` |
| `POST_SEND_TYPE_REGISTERED_AND_PERSONAL` | `post_send_type_registered_and_personal` |
| `POST_SEND_TYPE_REGISTERED_AND_RECEIPT` | `post_send_type_registered_and_receipt` |
| `POST_SEND_TYPE_REGISTERED_THROWIN` | `post_send_type_registered_throwin` |

## PostSendType

| PHP case | API value |
| --- | --- |
| `POST_SEND_TYPE_STANDARD` | `post_send_type_standard` |
| `POST_SEND_TYPE_REGISTERED` | `post_send_type_registered` |
| `POST_SEND_TYPE_REGISTERED_AND_PERSONAL` | `post_send_type_registered_and_personal` |
| `POST_SEND_TYPE_REGISTERED_AND_RECEIPT` | `post_send_type_registered_and_receipt` |
| `POST_SEND_TYPE_REGISTERED_THROWIN` | `post_send_type_registered_throwin` |
| `POST_SEND_TYPE_PRIO` | `post_send_type_prio` |

## ProjectBudgetNotifyFrequency

| PHP case | API value |
| --- | --- |
| `ALWAYS` | `ALWAYS` |
| `ONCE` | `ONCE` |
| `NEVER` | `NEVER` |

## ProjectStatus

| PHP case | API value |
| --- | --- |
| `OPEN` | `OPEN` |
| `DONE` | `DONE` |
| `CANCEL` | `CANCEL` |

## RefreshCustomerData

| PHP case | API value |
| --- | --- |
| `FALSE` | `false` |
| `TRUE` | `true` |

## SalePriceLevel

| PHP case | API value |
| --- | --- |
| `SALEPRICE2` | `SALEPRICE2` |
| `SALEPRICE3` | `SALEPRICE3` |
| `SALEPRICE4` | `SALEPRICE4` |
| `SALEPRICE5` | `SALEPRICE5` |
| `SALEPRICE6` | `SALEPRICE6` |
| `SALEPRICE7` | `SALEPRICE7` |
| `SALEPRICE8` | `SALEPRICE8` |
| `SALEPRICE9` | `SALEPRICE9` |
| `SALEPRICE10` | `SALEPRICE10` |

## Salutation

| PHP case | API value |
| --- | --- |
| `NONE` | `0` |
| `MR` | `1` |
| `MRS` | `2` |
| `COMPANY` | `3` |
| `MR_AND_MRS` | `4` |
| `MARRIED_COUPLE` | `5` |
| `FAMILY` | `6` |

## SendType

| PHP case | API value |
| --- | --- |
| `EMAIL` | `email` |
| `FAX` | `fax` |
| `POST` | `post` |

## SEPAAgreement

| PHP case | API value |
| --- | --- |
| `BASIC` | `BASIC` |
| `COR1` | `COR1` |
| `COMPANY` | `COMPANY` |
| `NONE` | `NULL` |

## SEPAPaymentLocalInstrument

| PHP case | API value |
| --- | --- |
| `CORE` | `CORE` |
| `COR1` | `COR1` |
| `B2B` | `B2B` |

## SEPAPaymentSequenceType

| PHP case | API value |
| --- | --- |
| `FRST` | `FRST` |
| `OOFF` | `OOFF` |
| `FNAL` | `FNAL` |
| `RCUR` | `RCUR` |

## SEPAPaymentType

| PHP case | API value |
| --- | --- |
| `DEBIT` | `DEBIT` |
| `CREDIT` | `CREDIT` |

## ServiceDateType

| PHP case | API value |
| --- | --- |
| `DEFAULT` | `DEFAULT` |
| `SERVICE` | `SERVICE` |
| `DELIVERY` | `DELIVERY` |

## SortOrder

| PHP case | API value |
| --- | --- |
| `ASC` | `ASC` |
| `DESC` | `DESC` |

## TaskCategory

| PHP case | API value |
| --- | --- |
| `CALL` | `CALL` |
| `EMAIL` | `EMAIL` |
| `FAX` | `FAX` |
| `LUNCH` | `LUNCH` |
| `MEETING` | `MEETING` |
| `TRAVEL` | `TRAVEL` |
| `CUSTOM` | `CUSTOM` |

## TaskPriority

| PHP case | API value |
| --- | --- |
| `LOW` | `LOW` |
| `NORMAL` | `NORMAL` |
| `HIGH` | `HIGH` |

## TaskStatus

| PHP case | API value |
| --- | --- |
| `WAITING` | `WAITING` |
| `PROCESSING` | `PROCESSING` |
| `DONE` | `DONE` |
| `CANCEL` | `CANCEL` |

## TaxOption

| PHP case | API value |
| --- | --- |
| `N_STB` | `nStb` |
| `N_STB_UST_ID` | `nStbUstID` |
| `N_STB_NONE_UST_ID` | `nStbNoneUstID` |
| `N_STB_IM` | `nStbIm` |
| `REVERSE_CHARGE` | `revc` |
| `INTRA_COMMUNITY` | `IG` |
| `EXPORT_DELIVERY` | `AL` |
| `TAX_FREE_OTHER` | `sStfr` |
| `NONE` | `NULL` |

## WebhookContentType

| PHP case | API value |
| --- | --- |
| `FORM` | `form` |
| `JSON` | `json` |

## WebhookEvent

| PHP case | API value |
| --- | --- |
| `DOCUMENT_CREATE` | `document.create` |
| `DOCUMENT_UPDATE` | `document.update` |
| `DOCUMENT_COMPLETED` | `document.completed` |
| `DOCUMENT_DELETED` | `document.deleted` |
| `DOCUMENT_PAYMENT_ADD` | `document.payment_add` |
| `DOCUMENT_PAYMENT_DELETE` | `document.payment_delete` |
| `CUSTOMER_CREATE` | `customer.create` |
| `CUSTOMER_UPDATE` | `customer.update` |
| `CUSTOMER_DELETE` | `customer.delete` |
| `CONTACT_CREATE` | `contact.create` |
| `CONTACT_UPDATE` | `contact.update` |
| `CONTACT_DELETE` | `contact.delete` |
| `POSITION_CREATE` | `position.create` |
| `POSITION_UPDATE` | `position.update` |
| `POSITION_DELETE` | `position.delete` |
| `POSTBOX_CREATE` | `postbox.create` |
| `POSTBOX_UPDATE` | `postbox.update` |
| `POSTBOX_DELETE` | `postbox.delete` |
| `POSTBOX_SENT` | `postbox.sent` |

