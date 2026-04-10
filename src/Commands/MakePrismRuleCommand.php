<?php

namespace Fr3on\Prism\Commands;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Support\Str;

class MakePrismRuleCommand extends GeneratorCommand
{
    protected $signature = 'make:prism-rule {name : The name of the rule class}';

    protected $description = 'Create a new Laravel Prism audit rule';

    protected $type = 'Prism Rule';

    protected function getStub()
    {
        return __DIR__ . '/../../stubs/prism-rule.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace . '\Rules\Prism';
    }

    protected function replaceNamespace(&$stub, $name)
    {
        parent::replaceNamespace($stub, $name);

        $stub = str_replace(
            ['{{ name }}', '{{name}}'],
            Str::snake(class_basename($name)),
            $stub
        );

        return $this;
    }
}
