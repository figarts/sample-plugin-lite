<?php
/**
 * WordPress Hooks Integration Tests
 *
 * Tests WordPress actions and filters.
 *
 * @package Figarts_Skeleton
 */

/**
 * Test WordPress hooks functionality
 */
class WordPressHooksTest extends WP_UnitTestCase {

	/**
	 * Test add_action works
	 */
	public function test_add_action_works() {
		$executed = false;
		
		add_action( 'test_action', function() use ( &$executed ) {
			$executed = true;
		});
		
		do_action( 'test_action' );
		
		$this->assertTrue( $executed );
	}

	/**
	 * Test add_filter works
	 */
	public function test_add_filter_works() {
		add_filter( 'test_filter', function( $value ) {
			return $value . '_filtered';
		});
		
		$result = apply_filters( 'test_filter', 'original' );
		
		$this->assertEquals( 'original_filtered', $result );
	}

	/**
	 * Test plugin can register custom action
	 */
	public function test_custom_plugin_action() {
		$data = [];
		
		add_action( 'figarts_skeleton_init', function( $app ) use ( &$data ) {
			$data['app'] = $app;
		});
		
		do_action( 'figarts_skeleton_init', \Figarts\Skeleton\Application::get_instance() );
		
		$this->assertArrayHasKey( 'app', $data );
		$this->assertInstanceOf( \Figarts\Skeleton\Application::class, $data['app'] );
	}

	/**
	 * Test priority in hooks
	 */
	public function test_hook_priority() {
		$order = [];
		
		add_action( 'test_priority', function() use ( &$order ) {
			$order[] = 'second';
		}, 20 );
		
		add_action( 'test_priority', function() use ( &$order ) {
			$order[] = 'first';
		}, 10 );
		
		do_action( 'test_priority' );
		
		$this->assertEquals( [ 'first', 'second' ], $order );
	}
}

