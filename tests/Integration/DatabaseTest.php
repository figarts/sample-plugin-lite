<?php
/**
 * Database Integration Tests
 *
 * Tests WordPress database operations.
 *
 * @package Figarts_Skeleton
 */

/**
 * Test WordPress database functionality
 */
class DatabaseTest extends WP_UnitTestCase {

	/**
	 * Test database connection
	 */
	public function test_database_connection() {
		global $wpdb;
		
		$this->assertNotNull( $wpdb );
		$this->assertTrue( $wpdb instanceof wpdb );
	}

	/**
	 * Test can query WordPress tables
	 */
	public function test_can_query_wordpress_tables() {
		global $wpdb;
		
		$result = $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name = 'siteurl'" );
		
		$this->assertNotEmpty( $result );
	}

	/**
	 * Test can create and retrieve option
	 */
	public function test_can_create_option() {
		$option_name  = 'figarts_test_option';
		$option_value = 'test_value_' . time();
		
		update_option( $option_name, $option_value );
		
		$retrieved = get_option( $option_name );
		
		$this->assertEquals( $option_value, $retrieved );
		
		// Cleanup
		delete_option( $option_name );
	}

	/**
	 * Test transient API
	 */
	public function test_transient_api() {
		$transient_name = 'figarts_test_transient';
		$transient_value = [ 'data' => 'test' ];
		
		set_transient( $transient_name, $transient_value, HOUR_IN_SECONDS );
		
		$retrieved = get_transient( $transient_name );
		
		$this->assertEquals( $transient_value, $retrieved );
		
		// Cleanup
		delete_transient( $transient_name );
	}

	/**
	 * Test can create post
	 */
	public function test_can_create_post() {
		$post_id = $this->factory()->post->create([
			'post_title'   => 'Test Post',
			'post_content' => 'Test content',
			'post_status'  => 'publish',
		]);
		
		$this->assertGreaterThan( 0, $post_id );
		
		$post = get_post( $post_id );
		
		$this->assertEquals( 'Test Post', $post->post_title );
		$this->assertEquals( 'publish', $post->post_status );
	}

	/**
	 * Test can create user
	 */
	public function test_can_create_user() {
		$user_id = $this->factory()->user->create([
			'user_login' => 'testuser_' . time(),
			'user_email' => 'test' . time() . '@example.com',
		]);
		
		$this->assertGreaterThan( 0, $user_id );
		
		$user = get_user_by( 'id', $user_id );
		
		$this->assertInstanceOf( WP_User::class, $user );
	}
}

