<?php
/**
 * Application Configuration
 *
 * Core application configuration settings.
 *
 * @package Figarts_Skeleton
 */

return [
	'name'      => 'Figarts Skeleton',
	'version'   => '1.0.0',
	'debug'     => defined( 'WP_DEBUG' ) && WP_DEBUG,
	'timezone'  => get_option( 'timezone_string', 'UTC' ),
	'locale'    => get_locale(),
	'url'       => plugin_dir_url( FIGARTS_SKELETON_PLUGIN_FILE ),
	'path'      => plugin_dir_path( FIGARTS_SKELETON_PLUGIN_FILE ),
	'namespace' => 'Figarts\\Skeleton',
	'providers' => [
		// Add your service providers here
	],
	'aliases'   => [
		'App' => \Figarts\Skeleton\Facades\App::class,
	],
];
