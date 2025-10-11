<?php
/**
 * Example Feature Tests
 *
 * @package Figarts_Skeleton
 */

test('example feature test', function () {
	$app = app();
	
	expect($app)->not->toBeNull();
});

test('application configuration is loaded', function () {
	$app = app();
	
	// Test that app can resolve container
	$container = $app->get_container();
	
	expect($container)->not->toBeNull();
});

