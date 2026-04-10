<?php

namespace Fr3on\Prism\Rules;

use Illuminate\Database\Eloquent\Model;

class SensitiveFillableRule implements PrismRule
{
    public function name(): string
    {
        return 'sensitive_fillable_not_hidden';
    }

    public function check(Model $model): array
    {
        $patterns = config('prism.sensitive_field_patterns', []);
        $fillable = $model->getFillable();
        $hidden = $model->getHidden();
        $severity = config('prism.rules.' . $this->name(), 'error');

        if ($severity === 'ignore' || empty($fillable) || empty($patterns)) {
            return [];
        }

        $results = [];
        $found = false;

        foreach ($fillable as $field) {
            foreach ($patterns as $pattern) {
                if (stripos($field, $pattern) !== false) {
                    if (! in_array($field, $hidden)) {
                        $found = true;
                        
                        $result = new RuleResult(
                            $severity,
                            "\$fillable contains '$field' but \$hidden does not — potential data leak",
                            '$fillable',
                            "'$field'"
                        );
                        
                        $results[] = $result;
                    }
                }
            }
        }

        if (! $found) {
            $results[] = RuleResult::ok('no sensitive fields exposed in $fillable');
        }

        return $results;
    }
}
