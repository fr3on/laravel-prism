<?php

namespace Fr3on\Prism\Rules;

use Fr3on\Prism\SchemaReader;
use Illuminate\Database\Eloquent\Model;

class MissingFillableRule implements PrismRule
{
    protected SchemaReader $schemaReader;

    public function __construct(SchemaReader $schemaReader)
    {
        $this->schemaReader = $schemaReader;
    }

    public function name(): string
    {
        return 'db_column_not_in_fillable';
    }

    public function check(Model $model): array
    {
        $severity = config('prism.rules.' . $this->name(), 'error');
        if ($severity === 'ignore') {
            return [];
        }

        // If the model is completely unguarded, and $fillable is empty, that's caught by another rule.
        // But for this rule, if guarded is empty and fillable is empty, we consider everything fillable.
        if (! $model->isGuarded('*') || count($model->getGuarded()) === 0) {
            // Unrestricted mass assignment, technically no column is missing from fillable
            // because fillable isn't restricting.
            if (empty($model->getFillable())) {
                return [];
            }
        }

        $fillable = $model->getFillable();
        $guarded = $model->getGuarded();
        
        // These are standard unguarded columns typical in Laravel
        $ignoreColumns = ['id', 'created_at', 'updated_at', 'deleted_at'];

        $columns = $this->schemaReader->getColumns($model);
        
        $results = [];
        foreach ($columns as $column) {
            $name = $column['name'];
            
            if (in_array($name, $ignoreColumns)) {
                continue;
            }

            // Exclude guarded properties
            if (in_array($name, $guarded) || in_array('*', $guarded)) {
               if(!in_array('*', $guarded)) {
                   continue;
               }
            }

            if (! in_array($name, $fillable)) {
                $results[] = new RuleResult(
                    $severity,
                    "column '$name' in migration but absent from \$fillable",
                    null,
                    "'$name'"
                );
            }
        }

        return $results;
    }
}
