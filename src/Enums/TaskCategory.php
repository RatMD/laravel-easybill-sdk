<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

enum TaskCategory: string
{
    /**
     * Schedule a phone call.
     */
    case CALL = 'CALL';

    /**
     * Prepare or send an email.
     */
    case EMAIL = 'EMAIL';

    /**
     * Prepare or send a fax.
     */
    case FAX = 'FAX';

    /**
     * Schedule a lunch appointment.
     */
    case LUNCH = 'LUNCH';

    /**
     * Schedule a meeting.
     */
    case MEETING = 'MEETING';

    /**
     * Plan a trip.
     */
    case TRAVEL = 'TRAVEL';

    /**
     * Use a custom task category.
     */
    case CUSTOM = 'CUSTOM';
}
