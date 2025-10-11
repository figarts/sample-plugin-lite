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
	// Define plugin constants.
	if ( ! defined( 'FIGARTS_SKELETON_VERSION' ) ) {
		define( 'FIGARTS_SKELETON_VERSION', '1.0.0' );
	}
	if ( ! defined( 'FIGARTS_SKELETON_PLUGIN_FILE' ) ) {
		define( 'FIGARTS_SKELETON_PLUGIN_FILE', dirname( __DIR__ ) . '/figarts-skeleton.php' );
	}
	if ( ! defined( 'FIGARTS_SKELETON_PLUGIN_DIR' ) ) {
		define( 'FIGARTS_SKELETON_PLUGIN_DIR', dirname( __DIR__ ) . '/' );
	}
	if ( ! defined( 'FIGARTS_SKELETON_PLUGIN_URL' ) ) {
		define( 'FIGARTS_SKELETON_PLUGIN_URL', 'http://example.org/wp-content/plugins/sample-plugin/' );
	}
	if ( ! defined( 'FIGARTS_SKELETON_PLUGIN_BASENAME' ) ) {
		define( 'FIGARTS_SKELETON_PLUGIN_BASENAME', 'sample-plugin/figarts-skeleton.php' );
	}

	require dirname( __DIR__ ) . '/figarts-skeleton.php';
}

tests_add_filter( 'muplugins_loaded', '_manually_load_plugin' );

// Start up the WP testing environment.
require "{$_tests_dir}/includes/bootstrap.php";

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

