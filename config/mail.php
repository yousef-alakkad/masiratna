<?php

return [

    'default' => env('MAIL_MAILER', 'smtp'),

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => env('MAIL_HOST', 'smtp-mail.outlook.com'),
            'port' => env('MAIL_PORT', 587),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'), // tls بدل starttls
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'), // نتركها فارغة في .env
            'timeout' => null,
            'auth_mode' => 'xoauth2',
        ],

        // بقية mailers...
    ],

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'admin@masiratna.com'),
        'name' => env('MAIL_FROM_NAME', 'Masiratna'),
    ],

    'markdown' => [
        'theme' => 'default',
        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],

];
