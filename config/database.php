<?php

return [
    'default' => 'wordpress',
    'connections' => [
        'wordpress' => [
            'driver' => 'wordpress',
            'host' => DB_HOST,
            'database' => DB_NAME,
            'username' => DB_USER,
            'password' => DB_PASSWORD,
            'charset' => DB_CHARSET,
            'collation' => DB_COLLATE,
            'prefix' => $GLOBALS['wpdb']->prefix,
        ],
    ],
    'migrations' => [
        'table' => 'figarts_migrations',
        'path' => plugin_dir_path(FIGARTS_SKELETON_PLUGIN_FILE) . 'database/migrations',
    ],
];
