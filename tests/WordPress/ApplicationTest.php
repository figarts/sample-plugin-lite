<?php
/**
 * Application WordPress Integration Tests (Pest)
 *
 * @package Figarts_Skeleton
 */

use Figarts\Skeleton\Application;

test('plugin initializes with WordPress', function () {
	$app = Application::get_instance();
	
	expect($app)->toBeInstanceOf(Application::class)
		->and($app->get_container())->not->toBeNull();
});

test('WordPress constants are defined', function () {
	expect(defined('ABSPATH'))->toBeTrue()
		->and(defined('FIGARTS_SKELETON_VERSION'))->toBeTrue()
		->and(defined('FIGARTS_SKELETON_PLUGIN_DIR'))->toBeTrue();
});

test('WordPress functions are available', function () {
	expect(function_exists('get_option'))->toBeTrue()
		->and(function_exists('add_action'))->toBeTrue()
		->and(function_exists('add_filter'))->toBeTrue();
});

test('service binding works with WordPress', function () {
	$app = Application::get_instance();
	
	$app->get_container()->singleton('test_service', function() {
		return new class {
			public function get_site_url() {
				return get_site_url();
			}
		};
	});
	
	$service = $app->make('test_service');
	
	expect($service->get_site_url())->toBeString();
});

test('configuration loads WordPress values', function () {
	$config_file = dirname(__DIR__, 2) . '/config/app.php';
	
	expect($config_file)->toBeFile();
	
	$config = require $config_file;
	
	expect($config)->toBeArray()
		->and($config)->toHaveKeys(['name', 'locale', 'debug']);
});

