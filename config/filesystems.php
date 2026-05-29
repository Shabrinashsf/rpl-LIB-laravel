<?php

return [

    'default' => env('FILESYSTEM_DISK', 'public'),

    'profile_disk' => env('PROFILE_DISK', 'public'),

    'cover_disk' => env('COVER_DISK', 'public'),

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'auto'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('R2_PUBLIC_URL', env('AWS_URL')),
            'endpoint' => env('AWS_ENDPOINT', sprintf(
                'https://%s.r2.cloudflarestorage.com',
                env('R2_ACCOUNT_ID', '')
            )),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
        ],

    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];