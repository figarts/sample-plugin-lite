<?php
/**
 * Application Integration Tests
 *
 * Tests that run with real WordPress loaded.
 *
 * @package Figarts_Skeleton
 */

use Figarts\Skeleton\Application;

/**
 * Test Application with WordPress loaded
 */
class ApplicationIntegrationTest extends WP_UnitTestCase {

	/**
	 * Test plugin initialization
	 */
	public function test_plugin_initializes_with_wordpress() {
		$app = Application::get_instance();
		
		$this->assertInstanceOf( Application::class, $app );
		$this->assertNotNull( $app->get_container() );
	}

	/**
	 * Test WordPress constants are defined
	 */
	public function test_wordpress_constants_defined() {
		$this->assertTrue( defined( 'ABSPATH' ) );
		$this->assertTrue( defined( 'FIGARTS_SKELETON_VERSION' ) );
		$this->assertTrue( defined( 'FIGARTS_SKELETON_PLUGIN_DIR' ) );
	}

	/**
	 * Test WordPress functions are available
	 */
	public function test_wordpress_functions_available() {
		$this->assertTrue( function_exists( 'get_option' ) );
		$this->assertTrue( function_exists( 'add_action' ) );
		$this->assertTrue( function_exists( 'add_filter' ) );
	}

	/**
	 * Test service binding works with WordPress
	 */
	public function test_service_binding_with_wordpress() {
		$app = Application::get_instance();
		
		$app->get_container()->singleton( 'test_service', function() {
			return new class {
				public function get_site_url() {
					return get_site_url();
				}
			};
		});
		
		$service = $app->make( 'test_service' );
		
		$this->assertIsString( $service->get_site_url() );
	}

	/**
	 * Test configuration loading with WordPress
	 */
	public function test_config_loads_wordpress_values() {
		// Config file uses get_option() and get_locale()
		$config_file = $this->get_app_path() . 'config/app.php';
		
		$this->assertFileExists( $config_file );
		
		$config = require $config_file;
		
		$this->assertIsArray( $config );
		$this->assertArrayHasKey( 'name', $config );
		$this->assertArrayHasKey( 'locale', $config );
	}

	/**
	 * Helper to get app path
	 */
	private function get_app_path() {
		return dirname( dirname( __DIR__ ) ) . '/';
	}
}

