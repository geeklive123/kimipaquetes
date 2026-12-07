<?php

return [
    'system_name' => env('APP_NAME', 'KIMY Paquetes'),
    'company' => [
        'name' => env('KIMY_COMPANY_NAME', 'Paquetería KIMY'),
        'phone' => env('KIMY_PHONE'),
        'address' => env('KIMY_ADDRESS'),
    ],
    'main_branch' => [
        'name' => env('KIMY_MAIN_BRANCH_NAME', 'Principal'),
    ],
    'tracking_prefix' => env('KIMY_TRACKING_PREFIX', 'KIM'),
    'initial_owner' => [
        'name' => env('KIMY_OWNER_NAME'),
        'email' => env('KIMY_OWNER_EMAIL'),
        'password' => env('KIMY_OWNER_PASSWORD'),
    ],
    'qr_logo_path' => env('KIMY_QR_LOGO_PATH') ?: public_path('images/kimy-logo.png'),
    'demo_password' => env('KIMY_DEMO_PASSWORD'),
];
