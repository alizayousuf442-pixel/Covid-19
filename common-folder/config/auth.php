<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'hospital' => [ 
            'driver' => 'session',
            'provider' => 'hospitals',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'hospitals' => [ // 👈 New provider for hospital table
            'driver' => 'eloquent',
            'model' => App\Models\Hospital::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'hospitals' => [ // 👈 Password reset config for hospitals
            'provider' => 'hospitals',
            'table' => 'hospital_password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
