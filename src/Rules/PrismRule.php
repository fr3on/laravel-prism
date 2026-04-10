<?php

namespace Fr3on\Prism\Rules;

use Illuminate\Database\Eloquent\Model;

interface PrismRule
{
    /**
     * Get the configured name for this rule.
     *
     * @return string
     */
    public function name(): string;

    /**
     * Perform the rule evaluation on the model.
     *
     * @param Model $model
     * @return array<RuleResult>
     */
    public function check(Model $model): array;
}
