<?php declare(strict_types=1);

namespace Rat\EasyBill\Enums;

/**
 * @internal
 */
enum HTTPMethod: string
{
    /**
     * Request the supported HTTP operations.
     */
    case OPTIONS = "OPTIONS";

    /**
     * Retrieve a resource or collection.
     */
    case GET = "GET";

    /**
     * Apply a partial update.
     */
    case PATCH = "PATCH";

    /**
     * Submit data or trigger an action.
     */
    case POST = "POST";

    /**
     * Write data to the specified resource.
     */
    case PUT = "PUT";

    /**
     * Remove the specified resource.
     */
    case DELETE = "DELETE";
}
