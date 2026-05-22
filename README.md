# php-dbt-test

A Laravel-native DataPlatform skeleton for ETL + SQL-model workflows.

## Included MVP foundation

- DataPlatform folder structure for Extract/Transform/Load/Orchestration domains
- SQL model configuration (`config/sql_models.php`, `config/sql_sources.php`, `config/sql_tests.php`)
- Basic pipeline config (`config/pipelines.php`)
- SQL model helper service for `ref()` and `source()` resolution
- Dependency resolver with circular dependency detection
- Materializer for `view` and `table` output SQL
- `sql-models:compile` command to compile `*.sql.blade.php` into concrete SQL files
- `DataPlatformServiceProvider` to register configs and command
- Sample staging + mart model templates

## Next steps

1. Register `App\Providers\DataPlatformServiceProvider::class` in `config/app.php`.
2. Wire `ref()` / `source()` into your SQL rendering context via Blade directives or bound helper object.
3. Add run/test/docs commands and artifact writers (`manifest.json`, `run_results.json`, `test_results.json`).
4. Add orchestration pipelines and extract/load handlers.
