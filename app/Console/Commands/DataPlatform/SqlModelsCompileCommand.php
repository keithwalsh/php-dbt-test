<?php

namespace App\Console\Commands\DataPlatform;

use App\DataPlatform\Transform\SqlModels\Services\ModelFinder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

class SqlModelsCompileCommand extends Command
{
    protected $signature = 'sql-models:compile {--model=}';
    protected $description = 'Compile Blade SQL models into concrete SQL files';

    public function handle(ModelFinder $finder): int
    {
        $models = $finder->discover();
        $target = $this->option('model');

        foreach ($models as $name => $path) {
            if ($target && $target !== $name) {
                continue;
            }

            $template = File::get($path);
            $compiled = Blade::render($template, ['vars' => []]);

            $relative = str_replace(config('sql_models.models_path') . DIRECTORY_SEPARATOR, '', $path);
            $output = str_replace('.blade.php', '', $relative);
            $destination = rtrim(config('sql_models.compiled_path'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $output;

            File::ensureDirectoryExists(dirname($destination));
            File::put($destination, $compiled);

            $this->line("Compiled [{$name}] -> {$destination}");
        }

        return self::SUCCESS;
    }
}
