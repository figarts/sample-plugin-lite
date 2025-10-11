<?php
/**
 * Pest Configuration File
 *
 * @package Figarts_Skeleton
 */

use Figarts\Skeleton\Application;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

// uses(TestCase::class)->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
	return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * Get the application instance for testing
 *
 * @return Application
 */
function app(): Application {
	// Define WordPress constants if not already defined
	if ( ! defined( 'ABSPATH' ) ) {
		define( 'ABSPATH', __DIR__ . '/../' );
	}
	if ( ! defined( 'FIGARTS_SKELETON_VERSION' ) ) {
		define( 'FIGARTS_SKELETON_VERSION', '1.0.0' );
	}
	if ( ! defined( 'FIGARTS_SKELETON_PLUGIN_FILE' ) ) {
		define( 'FIGARTS_SKELETON_PLUGIN_FILE', __DIR__ . '/../figarts-skeleton.php' );
	}
	if ( ! defined( 'FIGARTS_SKELETON_PLUGIN_DIR' ) ) {
		define( 'FIGARTS_SKELETON_PLUGIN_DIR', __DIR__ . '/../' );
	}
	if ( ! defined( 'FIGARTS_SKELETON_PLUGIN_URL' ) ) {
		define( 'FIGARTS_SKELETON_PLUGIN_URL', 'http://example.com/wp-content/plugins/sample-plugin/' );
	}
	if ( ! defined( 'FIGARTS_SKELETON_PLUGIN_BASENAME' ) ) {
		define( 'FIGARTS_SKELETON_PLUGIN_BASENAME', 'sample-plugin/figarts-skeleton.php' );
	}

	// Mock WordPress functions if they don't exist
	if ( ! function_exists( 'get_option' ) ) {
		function get_option( $option, $default = false ) {
			return $default;
		}
	}
	if ( ! function_exists( 'get_locale' ) ) {
		function get_locale() {
			return 'en_US';
		}
	}
	if ( ! function_exists( 'esc_html__' ) ) {
		function esc_html__( $text, $domain = 'default' ) {
			return $text;
		}
	}
	if ( ! function_exists( 'esc_html' ) ) {
		function esc_html( $text ) {
			return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
		}
	}

	// Load the autoloader
	require_once __DIR__ . '/../bootstrap/autoloader.php';

	return Application::boot();
}

