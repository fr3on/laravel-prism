<?php

namespace Fr3on\Prism\Rules;

use Fr3on\Prism\SchemaReader;
use Illuminate\Database\Eloquent\Model;

class DeadCastRule implements PrismRule
{
    protected SchemaReader $schemaReader;

    public function __construct(SchemaReader $schemaReader)
    {
        $this->schemaReader = $schemaReader;
    }

    public function name(): string
    {
        return 'cast_without_db_column';
    }

    public function check(Model $model): array
    {
        $severity = config('prism.rules.' . $this->name(), 'warn');
        if ($severity === 'ignore') {
            return [];
        }

        // We only care about explicitly declared casts, except maybe some dates
        $casts = $model->getCasts();
        
        // Remove standard eloquent properties from cast list to avoid false positives
        $ignoreCasts = ['id', 'deleted_at', 'created_at', 'updated_at'];
        
        $results = [];
        $found = false;

        foreach ($casts as $field => $type) {
            if (in_array($field, $ignoreCasts)) {
                continue;
            }

            if (! $this->schemaReader->hasColumn($model, $field)) {
                $found = true;
                $results[] = new RuleResult(
                    $severity,
                    "\$casts['$field'] is declared but column does not exist in DB",
                    "\$casts['$field']"
                );
            }
        }
        
        if (! $found && ! empty($casts)) {
            $results[] = RuleResult::ok('all casts match DB column types');
        }

        return $results;
    }
}
