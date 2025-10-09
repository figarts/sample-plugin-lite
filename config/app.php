<?php

return [
    'name' => 'Figarts Skeleton',
    'version' => '1.0.0',
    'debug' => defined('WP_DEBUG') && WP_DEBUG,
    'timezone' => get_option('timezone_string', 'UTC'),
    'locale' => get_locale(),
    'url' => plugin_dir_url(FIGARTS_SKELETON_PLUGIN_FILE),
    'path' => plugin_dir_path(FIGARTS_SKELETON_PLUGIN_FILE),
    'namespace' => 'Figarts\\Skeleton',
    'providers' => [
        \Figarts\Skeleton\Providers\ConfigServiceProvider::class,
        \Figarts\Skeleton\Providers\DatabaseServiceProvider::class,
        \Figarts\Skeleton\Providers\WordPressServiceProvider::class,
    ],
    'aliases' => [
        'App' => \Figarts\Skeleton\Facades\App::class,
        'Config' => \Figarts\Skeleton\Facades\Config::class,
        'DB' => \Figarts\Skeleton\Facades\DB::class,
        'Hooks' => \Figarts\Skeleton\Facades\Hooks::class,
        'PostTypes' => \Figarts\Skeleton\Facades\PostTypes::class,
        'Taxonomies' => \Figarts\Skeleton\Facades\Taxonomies::class,
        'MetaBoxes' => \Figarts\Skeleton\Facades\MetaBoxes::class,
        'Assets' => \Figarts\Skeleton\Facades\Assets::class,
    ],
];
