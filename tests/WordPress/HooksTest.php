<?php
/**
 * WordPress Hooks Tests (Pest)
 *
 * @package Figarts_Skeleton
 */

test('add_action works', function () {
	$executed = false;
	
	add_action('test_action', function() use (&$executed) {
		$executed = true;
	});
	
	do_action('test_action');
	
	expect($executed)->toBeTrue();
});

test('add_filter works', function () {
	add_filter('test_filter', function($value) {
		return $value . '_filtered';
	});
	
	$result = apply_filters('test_filter', 'original');
	
	expect($result)->toBe('original_filtered');
});

test('custom plugin action can be registered', function () {
	$data = [];
	
	add_action('figarts_skeleton_init', function($app) use (&$data) {
		$data['app'] = $app;
	});
	
	do_action('figarts_skeleton_init', \Figarts\Skeleton\Application::get_instance());
	
	expect($data)->toHaveKey('app')
		->and($data['app'])->toBeInstanceOf(\Figarts\Skeleton\Application::class);
});

test('hook priority is respected', function () {
	$order = [];
	
	add_action('test_priority', function() use (&$order) {
		$order[] = 'second';
	}, 20);
	
	add_action('test_priority', function() use (&$order) {
		$order[] = 'first';
	}, 10);
	
	do_action('test_priority');
	
	expect($order)->toBe(['first', 'second']);
});

test('filter can modify data', function () {
	add_filter('test_data_filter', function($data) {
		$data['modified'] = true;
		return $data;
	});
	
	$data = apply_filters('test_data_filter', ['original' => true]);
	
	expect($data)->toHaveKeys(['original', 'modified'])
		->and($data['modified'])->toBeTrue();
});

test('action can pass multiple parameters', function () {
	$captured = [];
	
	add_action('test_multi_params', function($a, $b, $c) use (&$captured) {
		$captured = [$a, $b, $c];
	}, 10, 3);
	
	do_action('test_multi_params', 'first', 'second', 'third');
	
	expect($captured)->toBe(['first', 'second', 'third']);
});

