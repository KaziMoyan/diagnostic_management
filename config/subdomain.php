<?php

return [
    'subdomain' => [
        'bho' => [
            'database' => 'dreammak_bho',
            'username' => 'dreammak_bho',
            'password' => 'dreammak_bho',
            'host' => '127.0.0.1',
        ],
        'demo' => [
            'database' => 'dreammak_demo',
            'username' => 'dreammak_demo',
            'password' => 'dreammak_demo',
            'host' => '127.0.0.1',
        ],
        '127' => [
            'database' => 'diagnostic',
            'username' => 'root',
            'password' => '',
            'host' => '127.0.0.1',
        ],
        // Add more subdomains as needed...
    ],
    'default' => [
        'database' => 'diagnostic',
        'username' => 'root',
        'password' => '',
        'host' => '127.0.0.1',
    ],
];
