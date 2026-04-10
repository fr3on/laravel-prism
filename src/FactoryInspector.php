<?php

namespace Fr3on\Prism;

use Illuminate\Database\Eloquent\Model;
use ReflectionClass;
use ReflectionException;
use Carbon\Carbon;
use BackedEnum;
use UnitEnum;

class FactoryInspector
{
    /**
     * Inspect the factory definition for a given model and return an array of expected types.
     *
     * @param string $modelClass
     * @return array<string, string>
     */
    public function inspect(string $modelClass): array
    {
        if (! method_exists($modelClass, 'factory')) {
            return [];
        }

        try {
            $factory = $modelClass::factory();
        } catch (\Throwable $e) {
            return [];
        }

        if (! method_exists($factory, 'definition')) {
            return [];
        }

        try {
            $definition = $factory->definition();
        } catch (\Throwable $e) {
            // Execution of definition failed, potentially due to missing setup.
            return [];
        }

        $types = [];

        foreach ($definition as $key => $value) {
            $types[$key] = $this->determineType($value);
        }

        return $types;
    }

    /**
     * Determine a normalized type representation for a PHP value.
     *
     * @param mixed $value
     * @return string
     */
    protected function determineType(mixed $value): string
    {
        if ($value === null) {
            return 'null';
        }

        if ($value instanceof \Closure) {
            // Evaluates delayed relationships often done as closures
            return 'closure';
        }

        if ($value instanceof Carbon || $value instanceof \DateTime) {
            return 'datetime';
        }
        
        if ($value instanceof UnitEnum) {
            return 'enum';
        }

        $type = strtolower(gettype($value));

        if ($type === 'double') {
            return 'float';
        }

        if ($type === 'integer') {
            return 'int';
        }

        if ($type === 'boolean') {
            return 'bool';
        }

        return $type; // string, array, etc.
    }
}
