<?php

namespace App\DataPlatform\Transform\SqlModels\Services;

class Materializer
{
    public function toSql(string $model, string $compiledSelect): string
    {
        $meta = config("sql_models.models.{$model}", []);
        $schema = $meta['schema'] ?? config('sql_models.default_schema', 'analytics');
        $alias = $meta['alias'] ?? $model;
        $type = $meta['materialized'] ?? 'view';

        if ($type === 'table') {
            return "drop table if exists {$schema}.{$alias};\n\nselect * into {$schema}.{$alias}\nfrom (\n{$compiledSelect}\n) as src;";
        }

        return "create or alter view {$schema}.{$alias} as\n{$compiledSelect};";
    }
}
