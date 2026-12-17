# API reference

Resolve a resource with Laravel’s service container. Each page shows the PHP calls, REST paths, query parameters and return types. IDs in examples are placeholders. **Writes affect the configured account.**

[Resource usage](/guide/usage) · [Query helpers](/guide/queries) · [Client and events](/reference/client) · [Enum values](/reference/enums) · [Official Swagger UI](https://www.easybill.de/api/)

## Customers and contacts

- [Customers](/reference/resources/customers) — Find customers and suppliers by name, address or number.
- [Customer groups](/reference/resources/customer-groups) — Organize customers into groups.
- [Contacts](/reference/resources/contacts) — Manage individual contacts under a customer.

## Documents

- [Documents](/reference/resources/documents) — Create invoices, quotes and other sales documents.
- [Document versions](/reference/resources/document-versions) — Inspect a document’s revision history and download a file from a specific version.
- [Incoming documents](/reference/resources/incoming-documents) — Upload supplier invoices and credit notes, review their extracted data and retrieve the original files.
- [Attachments](/reference/resources/attachments) — Upload files and associate them with customers, projects or documents.
- [Post boxes](/reference/resources/post-boxes) — Track outgoing email, fax and postal deliveries after sending a document.
- [PDF templates](/reference/resources/pdf-templates) — Find layouts available for a particular document type.
- [Text templates](/reference/resources/text-templates) — Store reusable text for documents and messages.

## Payments

- [Document payments](/reference/resources/document-payments) — Record payments against an existing document and retrieve them by document ID or reference.
- [SEPA payments](/reference/resources/sepa-payments) — Prepare transfer or direct debit records for bank export.

## Products and stock

- [Positions](/reference/resources/positions) — Manage catalogue entries for products, services and reusable text.
- [Position groups](/reference/resources/position-groups) — Organize catalogue entries into groups that can share a customer discount.
- [Position discounts](/reference/resources/position-discounts) — Set a customer-specific discount for a single catalogue position.
- [Position group discounts](/reference/resources/position-group-discounts) — Apply a customer-specific discount to a group of catalogue positions.
- [Stocks](/reference/resources/stocks) — Review stock movements and record a change for a catalogue position.
- [Serial numbers](/reference/resources/serial-numbers) — Track individual units of a product and check which serial numbers are in use.

## Work management

- [Projects](/reference/resources/projects) — Track work for a customer, including its status, budget and due date.
- [Tasks](/reference/resources/tasks) — Manage work items with a status, priority and optional links to customers or projects.
- [Time tracking](/reference/resources/time-tracking) — Record working time and review entries by project, user or date range.

## Account and integrations

- [Logins](/reference/resources/logins) — Look up administrators and assistants.
- [Webhooks](/reference/resources/webhooks) — Register an HTTPS endpoint for selected easybill events and maintain its subscription.
