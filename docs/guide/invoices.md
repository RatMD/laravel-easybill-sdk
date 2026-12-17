# Issue an invoice

Use the [document resource](/reference/resources/documents) for each step. The examples assume you have verified the customer ID. Creating, finalizing and sending are separate live operations.

## Create a draft

Supply line prices in cents. In this example, `10000` represents a net price of €100.00 on a euro invoice.

~~~php
use Rat\EasyBill\Enums\DocumentType;
use Rat\EasyBill\Resources\DocumentResource;

$documents = app(DocumentResource::class);
$draft = $documents->create([
    'type' => DocumentType::INVOICE,
    'customer_id' => $customerId,
    'items' => [[
        'description' => 'Consulting',
        'quantity' => 1,
        'single_price_net' => 10000,
        'vat_percent' => 19,
    ]],
]);
~~~

Store `$draft['id']` with your local order. Check the recipient, currency, totals and tax settings before finalizing.

## Finalize the reviewed draft

~~~php
$invoice = $documents->done($draft['id']);
$pdf = $documents->pdf($invoice['id']);
~~~

For XRechnung or ZUGFeRD, see [document downloads](./files#download-a-stored-format).

## Send by email

This call sends a real message. Use a confirmed recipient address. The response indicates that easybill accepted the request. Check the [post box](/reference/resources/post-boxes) for delivery status.

~~~php
use Rat\EasyBill\Enums\SendType;
use Rat\EasyBill\Resources\PostBoxResource;

$documents->send($invoice['id'], SendType::EMAIL, ['to' => $recipient]);
$messages = app(PostBoxResource::class)->list(['document_id' => $invoice['id']]);
~~~

## Follow up

Use [document payments](/reference/resources/document-payments) to record a payment. For an eligible finalized invoice, `cancel()` creates a separate cancellation document. Keep both IDs.
