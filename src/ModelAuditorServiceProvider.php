<?php

namespace ashupithava\ModelAuditor;

use Illuminate\Support\ServiceProvider;
use ashupithava\ModelAuditor\Facades\Auditor;
use ashupithava\ModelAuditor\View\Components\History;

class ModelAuditorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/auditor.php', 'auditor');

        $this->app->singleton('auditor', function () {
            return new AuditorManager();
        });
    }

    public function boot(): void
    {
        $this->publishConfig();
        $this->publishMigrations();
        $this->publishViews();
        $this->loadViews();
        $this->registerComponents();
    }

    private function publishConfig(): void
    {
        $this->publishes([
            __DIR__.'/../config/auditor.php' => config_path('auditor.php'),
        ], 'auditor-config');
    }

    private function publishMigrations(): void
    {
        $this->publishes([
            __DIR__.'/../database/migrations/' => database_path('migrations'),
        ], 'auditor-migrations');

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    private function publishViews(): void
    {
        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/auditor'),
        ], 'auditor-views');
    }

    private function loadViews(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'auditor');
    }

    private function registerComponents(): void
    {
        $this->loadViewComponentsAs('auditor', [
            History::class,
        ]);
    }
}
