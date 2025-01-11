<?php

return [
    'subdomains' => [
        'diagnostic1' => [
            'database' => 'client1_db',
            'username' => 'client1_user',
            'password' => 'client1_pass',
            'host' => '127.0.0.1',
        ],
        'diagnostic2' => [
            'database' => 'client2_db',
            'username' => 'client2_user',
            'password' => 'client2_pass',
            'host' => '127.0.0.1',
        ],
        // Add more subdomains as needed...
    ],
    'default' => [
        'database' => 'admin_panel_v1',
        'username' => 'root',
        'password' => '',
        'host' => '127.0.0.1',
    ],
];
