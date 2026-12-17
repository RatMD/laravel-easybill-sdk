<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum WebhookEvent: string
{
    /**
     * A document draft was created.
     */
    case DOCUMENT_CREATE = 'document.create';

    /**
     * A document was updated.
     */
    case DOCUMENT_UPDATE = 'document.update';

    /**
     * A document was finalized.
     */
    case DOCUMENT_COMPLETED = 'document.completed';

    /**
     * A document was deleted.
     */
    case DOCUMENT_DELETED = 'document.deleted';

    /**
     * A payment was recorded for a document.
     */
    case DOCUMENT_PAYMENT_ADD = 'document.payment_add';

    /**
     * A payment was removed from a document.
     */
    case DOCUMENT_PAYMENT_DELETE = 'document.payment_delete';

    /**
     * A customer was created.
     */
    case CUSTOMER_CREATE = 'customer.create';

    /**
     * A customer was updated.
     */
    case CUSTOMER_UPDATE = 'customer.update';

    /**
     * A customer was deleted.
     */
    case CUSTOMER_DELETE = 'customer.delete';

    /**
     * A contact was created.
     */
    case CONTACT_CREATE = 'contact.create';

    /**
     * A contact was updated.
     */
    case CONTACT_UPDATE = 'contact.update';

    /**
     * A contact was deleted.
     */
    case CONTACT_DELETE = 'contact.delete';

    /**
     * A catalogue position was created.
     */
    case POSITION_CREATE = 'position.create';

    /**
     * A catalogue position was updated.
     */
    case POSITION_UPDATE = 'position.update';

    /**
     * A catalogue position was deleted.
     */
    case POSITION_DELETE = 'position.delete';

    /**
     * A post box entry was created.
     */
    case POSTBOX_CREATE = 'postbox.create';

    /**
     * A post box entry was updated.
     */
    case POSTBOX_UPDATE = 'postbox.update';

    /**
     * A post box entry was deleted.
     */
    case POSTBOX_DELETE = 'postbox.delete';

    /**
     * An outgoing message was sent successfully.
     */
    case POSTBOX_SENT = 'postbox.sent';
}
