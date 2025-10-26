<?php

return [

    'defaults' => [
        'guard' => 'web',   // default tetap web (siswa)
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users', // untuk siswa
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins', // untuk admin
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class, // model siswa
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class, // model admin
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'admins' => [
            'provider' => 'admins',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
