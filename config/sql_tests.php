<?php

return [
    'tests' => [
        [
            'model' => 'dim_customer',
            'type' => 'not_null',
            'column' => 'customer_id',
        ],
        [
            'model' => 'dim_customer',
            'type' => 'unique',
            'column' => 'customer_id',
        ],
    ],
];
