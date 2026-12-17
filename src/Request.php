<?php declare(strict_types=1);

namespace Rat\EasyBill;

use BackedEnum;
use InvalidArgumentException;
use Rat\EasyBill\Enums\HTTPMethod;

class Request
{
    /**
     * Prepare the relative API path and Guzzle request options.
     * @param HTTPMethod $method
     * @param string $path
     * @param array $body
     * @param array $query
     * @param array $headers
     * @param array $options
     * @param bool $binary
     * @return void
     * @throws InvalidArgumentException
     */
    public function __construct(
        public HTTPMethod $method,
        public string $path,
        public array $body = [],
        public array $query = [],
        public array $headers = [],
        public array $options = [],
        public bool $binary = false,
    ) {
        $this->path = trim($path, '/');
        if (preg_match('~^[a-z][a-z0-9+.-]*:|\\\\|(^|/)\.{1,2}(/|$)~i', $this->path)) {
            throw new \InvalidArgumentException('Expected a relative easybill API path.');
        }
        if ($headers) {
            $this->options['headers'] = array_replace($options['headers'] ?? [], $headers);
        }
        if ($query) {
            array_walk_recursive($query, static function (&$value) {
                if ($value instanceof BackedEnum) {
                    $value = $value->value;
                } elseif (is_bool($value)) {
                    $value = $value ? 'true' : 'false';
                }
            });
            $this->options['query'] = $query;
        }
        if ($method !== HTTPMethod::GET && $body !== []) {
            $this->options['json'] = $body;
        }
    }
}
