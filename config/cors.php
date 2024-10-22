<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:3000',
        'http://localhost:8000',
        'http://10.94.0.37:3000',
        'http://192.168.100.41:3000',
        'http://www.next.shipsearch.com',
        'https://www.next.shipsearch.com',
        'http://next.shipsearch.com',
        'https://next.shipsearch.com',
        'http://shipsearch.com',
        'https://shipsearch.com',
        'http://www.shipsearch.com',
        'https://www.shipsearch.com',
        'http://www.staging.shipsearch.com',
        'https://www.staging.shipsearch.com',
        'http://staging.shipsearch.com',
        'https://staging.shipsearch.com',
        'http://192.168.100.25:3000'
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
