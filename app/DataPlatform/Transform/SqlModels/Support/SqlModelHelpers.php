<?php

namespace App\DataPlatform\Transform\SqlModels\Support;

use App\DataPlatform\Transform\SqlModels\Exceptions\ModelNotFoundException;
use App\DataPlatform\Transform\SqlModels\Exceptions\SourceNotFoundException;

class SqlModelHelpers
{
    public function ref(string $modelName): string
    {
        $models = config('sql_models.models', []);
        $model = $models[$modelName] ?? null;

        if (! $model) {
            throw new ModelNotFoundException("Unknown model [{$modelName}]");
        }

        $schema = $model['schema'] ?? config('sql_models.default_schema', 'analytics');
        $alias = $model['alias'] ?? $modelName;

        return "{$schema}.{$alias}";
    }

    public function source(string $sourceName, string $tableName): string
    {
        $sources = config('sql_sources.sources', []);
        $table = $sources[$sourceName][$tableName] ?? null;

        if (! $table) {
            throw new SourceNotFoundException("Unknown source [{$sourceName}.{$tableName}]");
        }

        return $table;
    }
}
