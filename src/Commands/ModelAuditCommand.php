<?php

namespace Fr3on\Prism\Commands;

use Fr3on\Prism\FactoryInspector;
use Fr3on\Prism\ModelDiscovery;
use Fr3on\Prism\Rules\DeadCastRule;
use Fr3on\Prism\Rules\FactoryTypeMismatchRule;
use Fr3on\Prism\Rules\MissingFillableRule;
use Fr3on\Prism\Rules\PrismRule;
use Fr3on\Prism\Rules\RuleResult;
use Fr3on\Prism\Rules\SensitiveFillableRule;
use Fr3on\Prism\Rules\UnguardedModelRule;
use Fr3on\Prism\SchemaReader;
use Illuminate\Console\Command;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Database\Eloquent\Model;

class ModelAuditCommand extends Command
{
    protected $signature = 'model:audit {--ci : Exit with code 1 if any errors are found} {--model= : Only audit a specific model} {--format=text : Output format (text or json)}';

    protected $description = 'Audit Eloquent models for schema, factory, and fillable drift';

    /**
     * @var PrismRule[]
     */
    protected array $rules = [];

    public function __construct()
    {
        parent::__construct();
    }

    protected function initializeRules(): void
    {
        $schemaReader = new SchemaReader();
        $factoryInspector = new FactoryInspector();

        $this->rules = [
            new SensitiveFillableRule(),
            new DeadCastRule($schemaReader),
            new MissingFillableRule($schemaReader),
            new FactoryTypeMismatchRule($factoryInspector),
            new UnguardedModelRule(),
        ];
    }

    public function handle(ModelDiscovery $discovery)
    {
        $this->initializeRules();

        $models = $discovery->discover();

        if ($this->option('model')) {
            $modelName = $this->option('model');
            $models = array_filter($models, fn($model) => str_ends_with($model, "\\$modelName") || $model === $modelName);
        }

        $resultsTable = [];
        $totalErrors = 0;
        $totalWarns = 0;
        $cleanModelsCount = 0;

        if ($this->option('format') === 'text') {
            $this->line("");
            $this->line("<fg=cyan>Laravel Prism</>  <fg=gray>v1.0  ·  scanning " . count($models) . " models</>");
            $this->line("");
        }

        foreach ($models as $modelClass) {
            /** @var Model $instance */
            try {
                $instance = new $modelClass();
                // Check if table exists to avoid DB errors when running audit
                $instance->getConnection()->getSchemaBuilder()->hasTable($instance->getTable());
            } catch (\Throwable $e) {
                if ($this->option('format') === 'text') {
                    $this->error("Skipped {$modelClass}: " . $e->getMessage());
                }
                continue;
            }

            $modelResults = [];

            foreach ($this->rules as $rule) {
                try {
                    $results = $rule->check($instance);
                    $modelResults = array_merge($modelResults, $results);
                } catch (\Throwable $e) {
                    // Ignore schema reading errors for missing tables, etc.
                }
            }

            $hasIssues = false;
            foreach ($modelResults as $result) {
                if ($result->severity === 'error' || $result->severity === 'warn') {
                    $hasIssues = true;
                    break;
                }
            }

            if (! $hasIssues) {
                $cleanModelsCount++;
            } else {
                $resultsTable[$modelClass] = $modelResults;
                
                if ($this->option('format') === 'text') {
                    $this->line("<fg=green>$modelClass</>");
                    foreach ($modelResults as $result) {
                        if ($result->severity === 'error') {
                            $totalErrors++;
                            $this->line("  <fg=red>✗ ERROR</>   " . $this->highlight($result->message, $result->highlight, $result->component));
                        } elseif ($result->severity === 'warn') {
                            $totalWarns++;
                            $this->line("  <fg=yellow>~ WARN</>    " . $this->highlight($result->message, $result->highlight, $result->component));
                        } elseif ($result->severity === 'ok') {
                            $this->line("  <fg=green>✓ OK</>      " . $result->message);
                        }
                    }
                    $this->line("");
                } else {
                    foreach ($modelResults as $result) {
                        if ($result->severity === 'error') $totalErrors++;
                        if ($result->severity === 'warn') $totalWarns++;
                    }
                }
            }
        }

        if ($this->option('format') === 'json') {
            $this->outputJson($resultsTable, $totalErrors, $totalWarns, count($models));
            return ($this->option('ci') && $totalErrors > 0) ? 1 : 0;
        }

        if ($cleanModelsCount > 0) {
            $this->line("<fg=gray>... $cleanModelsCount models clean</>");
            $this->line("");
        }

        if ($totalErrors > 0 || $totalWarns > 0) {
            $this->line("<bg=red;fg=white> FAIL </> $totalErrors errors, $totalWarns warnings across " . count($models) . " models");
            $this->line("<fg=gray>  Run with --model=Order to focus on a single model.</>");
            $this->line("<fg=gray>  Run with --ci to exit code 1 on any error.</>");
            
            if ($this->option('ci') && $totalErrors > 0) {
                $this->line("<fg=gray>  Exit code: 1</>");
                return 1;
            }
        } else {
            $this->line("<bg=green;fg=white> PASS </> All discovered models are clean.");
        }

        return 0;
    }

    protected function outputJson(array $resultsTable, int $errors, int $warns, int $totalModels): void
    {
        $output = [
            'summary' => [
                'total_models' => $totalModels,
                'errors' => $errors,
                'warnings' => $warns,
                'status' => $errors > 0 ? 'fail' : 'pass',
            ],
            'models' => [],
        ];

        foreach ($resultsTable as $class => $results) {
            $output['models'][$class] = array_map(fn($r) => [
                'severity' => $r->severity,
                'message' => $r->message,
                'component' => $r->component,
                'highlight' => $r->highlight,
            ], $results);
        }

        $this->output->write(json_encode($output, JSON_PRETTY_PRINT));
    }

    protected function highlight(string $message, ?string $highlight, ?string $component): string
    {
        if ($component) {
            $message = str_replace($component, "<fg=white>$component</>", $message);
        }
        if ($highlight) {
            $message = str_replace($highlight, "<fg=yellow>$highlight</>", $message);
        }
        return $message;
    }
}
