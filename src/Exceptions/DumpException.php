<?php declare(strict_types=1);

namespace Rat\EasyBill\Exceptions;

use GuzzleHttp\Psr7\Stream;
use GuzzleHttp\Psr7\Uri;

class DumpException extends SDKException
{
    /**
     * Captured request details.
     * @var array
     */
    protected array $details;

    /**
     * Capture the prepared request for inspection.
     * @param array $details
     * @return void
     */
    public function __construct(array $details = [])
    {
        if (!empty($details['uri']) && $details['uri'] instanceof Uri) {
            $details['uri'] = [
                "scheme"    => $details['uri']->getScheme(),
                "userInfo"  => $details['uri']->getUserInfo(),
                "host"      => $details['uri']->getHost(),
                "port"      => $details['uri']->getPort(),
                "path"      => $details['uri']->getPath(),
                "query"     => $details['uri']->getQuery(),
                "fragment"  => $details['uri']->getFragment(),
            ];
        }

        if (($details['body'] ?? null) instanceof Stream) {
            $details['body'] = (string) $details['body'];
        }

        $this->details = $details;
        parent::__construct('Debugging');
    }

    /**
     * Return the captured request details for inspection.
     * @return array
     */
    public function getDetails(): array
    {
        return $this->details;
    }
}
