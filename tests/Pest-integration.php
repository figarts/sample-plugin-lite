<?php
/**
 * Pest Integration Tests Configuration
 *
 * Bootstrap file for WordPress integration tests using Pest syntax.
 *
 * @package Figarts_Skeleton
 */

// Determine WordPress test suite location.
$_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $_tests_dir ) {
	// Try local ./tmp first, then fall back to system temp
	$local_tmp = dirname( __DIR__ ) . '/tmp/wordpress-tests-lib';
	$_tests_dir = file_exists( $local_tmp ) ? $local_tmp : rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

if ( ! file_exists( "{$_tests_dir}/includes/functions.php" ) ) {
	echo "\nCould not find {$_tests_dir}/includes/functions.php\n";
	echo "Please run: bash bin/install-wp-tests.sh wordpress_test root 'password' localhost latest\n\n";
	exit( 1 );
}

// Give access to tests_add_filter() function.
require_once "{$_tests_dir}/includes/functions.php";

/**
 * Manually load the plugin being tested.
 */
function _manually_load_plugin() {
	// Load plugin file - it will define constants itself
	// Using require_once to prevent duplicate loading
	require_once dirname( __DIR__ ) . '/figarts-skeleton.php';
}

tests_add_filter( 'muplugins_loaded', '_manually_load_plugin' );

// Suppress warnings during WordPress test suite bootstrap
// (PHPUnit 11 compatibility warnings in WordPress test suite are harmless)
set_error_handler(
	function ( $errno, $errstr, $errfile ) {
		// Allow E_USER_* errors through (our code)
		if ( $errno & ( E_USER_ERROR | E_USER_WARNING | E_USER_NOTICE ) ) {
			return false;
		}
		// Suppress constant redefinition and PHPUnit compat warnings
		if ( strpos( $errstr, 'already defined' ) !== false || strpos( $errfile, 'phpunit6/compat.php' ) !== false ) {
			return true;
		}
		return false;
	},
	E_ALL
);

// Start up the WP testing environment.
require "{$_tests_dir}/includes/bootstrap.php";

// Restore default error handler
restore_error_handler();

/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/

/**
 * Get WordPress database instance
 *
 * @return wpdb
 */
function wpdb() {
	global $wpdb;
	return $wpdb;
}

/**
 * Create a test post
 *
 * @param array $args Post arguments.
 * @return int Post ID.
 */
function create_test_post( array $args = [] ) {
	$defaults = [
		'post_title'   => 'Test Post',
		'post_content' => 'Test content',
		'post_status'  => 'publish',
	];

	return wp_insert_post( array_merge( $defaults, $args ) );
}

/**
 * Create a test user
 *
 * @param array $args User arguments.
 * @return int User ID.
 */
function create_test_user( array $args = [] ) {
	$defaults = [
		'user_login' => 'testuser_' . time(),
		'user_email' => 'test' . time() . '@example.com',
		'user_pass'  => 'password',
	];

	return wp_insert_user( array_merge( $defaults, $args ) );
}

