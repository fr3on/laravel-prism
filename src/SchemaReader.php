<?php

namespace Fr3on\Prism;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SchemaReader
{
    /**
     * Cache for retrieved table columns.
     *
     * @var array<string, array>
     */
    protected array $cache = [];

    /**
     * Retrieve the database columns for the model's table.
     *
     * @param Model $model
     * @return array
     */
    public function getColumns(Model $model): array
    {
        $table = $model->getTable();

        if (isset($this->cache[$table])) {
            return $this->cache[$table];
        }

        // Available since Laravel 11.0: returns an array of column arrays containing keys like 'name', 'type', 'nullable', etc.
        $columns = Schema::getColumns($table);

        $this->cache[$table] = $columns;

        return $columns;
    }

    /**
     * Check if a column exists in the model's table.
     *
     * @param Model $model
     * @param string $columnName
     * @return bool
     */
    public function hasColumn(Model $model, string $columnName): bool
    {
        $columns = $this->getColumns($model);
        
        foreach ($columns as $column) {
            if ($column['name'] === $columnName) {
                return true;
            }
        }
        
        return false;
    }
}
