<?php

namespace Fr3on\Prism\Rules;

use Fr3on\Prism\FactoryInspector;
use Illuminate\Database\Eloquent\Model;

class FactoryTypeMismatchRule implements PrismRule
{
    protected FactoryInspector $inspector;

    public function __construct(FactoryInspector $inspector)
    {
        $this->inspector = $inspector;
    }

    public function name(): string
    {
        return 'factory_type_vs_cast_mismatch';
    }

    public function check(Model $model): array
    {
        $severity = config('prism.rules.' . $this->name(), 'error');
        if ($severity === 'ignore') {
            return [];
        }

        $factoryTypes = $this->inspector->inspect(get_class($model));
        if (empty($factoryTypes)) {
            return [];
        }

        // Eloquent handles casting internally through model
        $casts = $model->getCasts();
        
        $results = [];
        $found = false;

        foreach ($factoryTypes as $field => $factoryType) {
            if (! isset($casts[$field])) {
                continue;
            }

            // Simplify cast types
            $castType = strtolower($casts[$field]);
            if (str_contains($castType, 'json') || str_contains($castType, 'array') || str_contains($castType, 'collection')) {
                $castType = 'array';
            } elseif (str_contains($castType, 'int')) {
                $castType = 'int';
            } elseif (str_contains($castType, 'bool')) {
                $castType = 'bool';
            } elseif (str_contains($castType, 'datetime') || str_contains($castType, 'date')) {
                $castType = 'datetime';
            } elseif (class_exists($casts[$field]) && enum_exists($casts[$field])) {
                $castType = 'enum';
            }

            if ($factoryType === 'closure') {
                continue; // Cannot determine closure evaluation type cleanly here
            }
            if ($factoryType === 'null') {
                continue; // Nulls are fine usually
            }

            if ($castType !== $factoryType) {
                $found = true;
                $results[] = new RuleResult(
                    $severity,
                    "\$casts['$field'] is '$castType' but factory returns $factoryType — type mismatch",
                    "\$casts['$field']",
                    "'$castType'"
                );
            }
        }
        
        if (! $found && ! empty($casts)) {
            $results[] = RuleResult::ok('factory keys match fillable', null, null); // Based on the proposal example
        }

        return $results;
    }
}
