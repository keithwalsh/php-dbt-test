<?php

return [
    'default_schema' => 'analytics',
    'models_path' => resource_path('data-platform/sql-models/models'),
    'compiled_path' => storage_path('app/data-platform/compiled'),
    'artifacts_path' => storage_path('app/data-platform/artifacts'),

    'models' => [
        'stg_customers' => [
            'path' => 'staging/stg_customers',
            'schema' => 'analytics',
            'alias' => 'stg_customers',
            'materialized' => 'view',
            'tags' => ['customers', 'staging'],
            'enabled' => true,
        ],
        'dim_customer' => [
            'path' => 'marts/dim_customer',
            'schema' => 'analytics',
            'alias' => 'dim_customer',
            'materialized' => 'table',
            'tags' => ['customers', 'mart'],
            'enabled' => true,
        ],
    ],
];
