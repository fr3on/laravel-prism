<?php

namespace Fr3on\Prism\Rules;

class RuleResult
{
    /**
     * @param  string  $severity  'error', 'warn', 'info', or 'ok'
     * @param  string  $message  The description of the finding
     * @param  string|null  $component  The specific property/column that offended the rule (e.g., "$fillable")
     * @param  string|null  $highlight  A string to highlight within the output if necessary
     */
    public function __construct(
        public string $severity,
        public string $message,
        public ?string $component = null,
        public ?string $highlight = null
    ) {}

    public static function error(string $message, ?string $component = null, ?string $highlight = null): self
    {
        return new self('error', $message, $component, $highlight);
    }

    public static function warn(string $message, ?string $component = null, ?string $highlight = null): self
    {
        return new self('warn', $message, $component, $highlight);
    }

    public static function ok(string $message, ?string $component = null, ?string $highlight = null): self
    {
        return new self('ok', $message, $component, $highlight);
    }
}
