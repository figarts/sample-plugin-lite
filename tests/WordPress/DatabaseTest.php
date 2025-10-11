<?php
/**
 * WordPress Database Tests (Pest)
 *
 * @package Figarts_Skeleton
 */

test('database connection exists', function () {
	$wpdb = wpdb();
	
	expect($wpdb)->not->toBeNull()
		->and($wpdb)->toBeInstanceOf('wpdb');
});

test('can query WordPress tables', function () {
	$wpdb = wpdb();
	
	$result = $wpdb->get_var("SELECT option_value FROM {$wpdb->options} WHERE option_name = 'siteurl'");
	
	expect($result)->not->toBeEmpty();
});

test('can create and retrieve option', function () {
	$option_name  = 'figarts_test_option';
	$option_value = 'test_value_' . time();
	
	update_option($option_name, $option_value);
	$retrieved = get_option($option_name);
	
	expect($retrieved)->toBe($option_value);
	
	// Cleanup
	delete_option($option_name);
});

test('can delete option', function () {
	$option_name = 'figarts_delete_test';
	
	update_option($option_name, 'value');
	expect(get_option($option_name))->toBe('value');
	
	delete_option($option_name);
	expect(get_option($option_name))->toBeFalse();
});

test('transient API works', function () {
	$transient_name  = 'figarts_test_transient';
	$transient_value = ['data' => 'test', 'timestamp' => time()];
	
	set_transient($transient_name, $transient_value, HOUR_IN_SECONDS);
	$retrieved = get_transient($transient_name);
	
	expect($retrieved)->toBe($transient_value)
		->and($retrieved['data'])->toBe('test');
	
	// Cleanup
	delete_transient($transient_name);
});

test('can create post', function () {
	$post_id = create_test_post([
		'post_title'   => 'Pest Test Post',
		'post_content' => 'This is a test post created by Pest',
	]);
	
	expect($post_id)->toBeGreaterThan(0);
	
	$post = get_post($post_id);
	
	expect($post)->not->toBeNull()
		->and($post->post_title)->toBe('Pest Test Post')
		->and($post->post_status)->toBe('publish');
});

test('can update post', function () {
	$post_id = create_test_post(['post_title' => 'Original Title']);
	
	wp_update_post([
		'ID'         => $post_id,
		'post_title' => 'Updated Title',
	]);
	
	$post = get_post($post_id);
	
	expect($post->post_title)->toBe('Updated Title');
});

test('can delete post', function () {
	$post_id = create_test_post();
	
	expect(get_post($post_id))->not->toBeNull();
	
	wp_delete_post($post_id, true);
	
	expect(get_post($post_id))->toBeNull();
});

test('can create user', function () {
	$user_id = create_test_user([
		'user_login' => 'pestuser_' . time(),
		'user_email' => 'pest' . time() . '@example.com',
	]);
	
	expect($user_id)->toBeGreaterThan(0);
	
	$user = get_user_by('id', $user_id);
	
	expect($user)->toBeInstanceOf('WP_User')
		->and($user->exists())->toBeTrue();
});

test('can query posts', function () {
	// Create test posts
	create_test_post(['post_title' => 'Query Test 1']);
	create_test_post(['post_title' => 'Query Test 2']);
	
	$posts = get_posts([
		'post_type'      => 'post',
		'posts_per_page' => 10,
		's'              => 'Query Test',
	]);
	
	expect($posts)->toBeArray()
		->and(count($posts))->toBeGreaterThanOrEqual(2);
});

test('can work with post meta', function () {
	$post_id = create_test_post();
	
	add_post_meta($post_id, 'test_meta_key', 'test_meta_value');
	
	$meta = get_post_meta($post_id, 'test_meta_key', true);
	
	expect($meta)->toBe('test_meta_value');
	
	update_post_meta($post_id, 'test_meta_key', 'updated_value');
	
	$updated = get_post_meta($post_id, 'test_meta_key', true);
	
	expect($updated)->toBe('updated_value');
});

test('can create and assign terms', function () {
	$post_id = create_test_post();
	
	$term = wp_insert_term('Test Category', 'category');
	
	expect($term)->toBeArray()
		->and($term)->toHaveKey('term_id');
	
	wp_set_post_terms($post_id, [$term['term_id']], 'category');
	
	$terms = wp_get_post_terms($post_id, 'category');
	
	expect($terms)->toBeArray()
		->and(count($terms))->toBeGreaterThan(0)
		->and($terms[0]->name)->toBe('Test Category');
});

