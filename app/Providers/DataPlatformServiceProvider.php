<?php

namespace App\Providers;

use App\Console\Commands\DataPlatform\SqlModelsCompileCommand;
use Illuminate\Support\ServiceProvider;

class DataPlatformServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(config_path('sql_models.php'), 'sql_models');
        $this->mergeConfigFrom(config_path('sql_sources.php'), 'sql_sources');
        $this->mergeConfigFrom(config_path('sql_tests.php'), 'sql_tests');
        $this->mergeConfigFrom(config_path('pipelines.php'), 'pipelines');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                SqlModelsCompileCommand::class,
            ]);
        }
    }
}
