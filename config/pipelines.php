<?php

return [
    'refresh_customers' => [
        'steps' => [
            'extract_customers',
            'load_customers_stage',
            'run_customer_staging_models',
            'run_customer_marts',
            'test_customer_models',
        ],
    ],
];
