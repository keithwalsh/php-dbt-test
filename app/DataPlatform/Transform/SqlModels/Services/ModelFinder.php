<?php

namespace App\DataPlatform\Transform\SqlModels\Services;

use Illuminate\Support\Facades\File;

class ModelFinder
{
    /**
     * @return array<string,string>
     */
    public function discover(): array
    {
        $basePath = config('sql_models.models_path');
        $files = File::allFiles($basePath);
        $models = [];

        foreach ($files as $file) {
            if (! str_ends_with($file->getFilename(), '.sql.blade.php')) {
                continue;
            }

            $modelName = str_replace('.sql.blade.php', '', $file->getFilename());
            $models[$modelName] = $file->getPathname();
        }

        ksort($models);

        return $models;
    }
}
