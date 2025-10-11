<?php
/**
 * WordPress Integration Tests Bootstrap
 *
 * Loads WordPress test suite for integration testing.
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

// Forward custom PHPUnit Polyfills configuration to PHPUnit bootstrap file.
$_phpunit_polyfills_path = getenv( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH' );
if ( false !== $_phpunit_polyfills_path ) {
	define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', $_phpunit_polyfills_path );
}

if ( ! file_exists( "{$_tests_dir}/includes/functions.php" ) ) {
	echo "Could not find {$_tests_dir}/includes/functions.php\n";
	echo "\nPlease run the installation script first:\n";
	echo "  bash bin/install-wp-tests.sh <db-name> <db-user> <db-pass> [db-host] [wp-version] [skip-database-creation]\n\n";
	exit( 1 );
}

// Give access to tests_add_filter() function.
require_once "{$_tests_dir}/includes/functions.php";

/**
 * Manually load the plugin being tested.
 */
function _manually_load_plugin() {
	// Define plugin constants.
	define( 'FIGARTS_SKELETON_VERSION', '1.0.0' );
	define( 'FIGARTS_SKELETON_PLUGIN_FILE', dirname( __DIR__ ) . '/figarts-skeleton.php' );
	define( 'FIGARTS_SKELETON_PLUGIN_DIR', dirname( __DIR__ ) . '/' );
	define( 'FIGARTS_SKELETON_PLUGIN_URL', 'http://example.org/wp-content/plugins/sample-plugin/' );
	define( 'FIGARTS_SKELETON_PLUGIN_BASENAME', 'sample-plugin/figarts-skeleton.php' );

	require dirname( __DIR__ ) . '/figarts-skeleton.php';
}

tests_add_filter( 'muplugins_loaded', '_manually_load_plugin' );

// Start up the WP testing environment.
require "{$_tests_dir}/includes/bootstrap.php";

