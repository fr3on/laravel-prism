<?php

namespace Fr3on\Prism;

use Illuminate\Support\ServiceProvider;
use Fr3on\Prism\Commands\ModelAuditCommand;
use Fr3on\Prism\Commands\MakePrismRuleCommand;

class PrismServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/prism.php', 'prism');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'prism');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/prism.php' => config_path('prism.php'),
            ], 'prism-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/prism'),
            ], 'prism-views');

            $this->commands([
                ModelAuditCommand::class,
                MakePrismRuleCommand::class,
            ]);
        }

        // Register the Pulse card if the environment allows it
        if (class_exists(\Laravel\Pulse\Pulse::class)) {
            \Livewire\Livewire::component('prism-pulse-card', \Fr3on\Prism\Pulse\PrismPulseCard::class);
        }
    }
}
