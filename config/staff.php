<?php

return [
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
    'cashier' => [
        'email' => env('CASHIER_EMAIL'),
        'password' => env('CASHIER_PASSWORD'),
    ],
    'customer' => [
        'email' => env('CUSTOMER_EMAIL'),
        'password' => env('CUSTOMER_PASSWORD'),
    ],
];
