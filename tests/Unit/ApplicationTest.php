<?php
/**
 * Application Unit Tests
 *
 * @package Figarts_Skeleton
 */

use Figarts\Skeleton\Application;
use Figarts\Skeleton\Container\Container;

test('application can be instantiated', function () {
	$app = app();
	
	expect($app)->toBeInstanceOf(Application::class);
});

test('application is singleton', function () {
	$app1 = Application::get_instance();
	$app2 = Application::get_instance();
	
	expect($app1)->toBe($app2);
});

test('application has container', function () {
	$app = app();
	
	expect($app->get_container())->toBeInstanceOf(Container::class);
});

test('application can resolve services', function () {
	$app = app();
	
	// Bind a test service
	$app->get_container()->bind('test_service', function () {
		return 'test_value';
	});
	
	$result = $app->make('test_service');
	
	expect($result)->toBe('test_value');
});

test('application returns correct base path', function () {
	$app = app();
	
	$base_path = $app->base_path();
	
	expect($base_path)->toBeString();
	expect($base_path)->toEndWith('/');
});

test('application returns correct config path', function () {
	$app = app();
	
	$config_path = $app->config_path();
	
	expect($config_path)->toBeString();
	expect($config_path)->toContain('config');
});

