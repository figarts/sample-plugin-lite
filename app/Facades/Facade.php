<?php
/**
 * Base Facade Class
 *
 * @package Figarts_Skeleton
 */

namespace Figarts\Skeleton\Facades;

use Figarts\Skeleton\Application;

/**
 * Base Facade Class
 *
 * Provides Laravel-like facade functionality
 */
abstract class Facade {

	/**
	 * The application instance
	 *
	 * @var Application|null
	 */
	protected static $app;

	/**
	 * The resolved object instances
	 *
	 * @var array
	 */
	protected static $resolved = [];

	/**
	 * Get the application instance
	 */
	public static function get_facade_application() {
		return static::$app ? static::$app : Application::get_instance();
	}

	/**
	 * Set the application instance
	 *
	 * @param Application $app The application instance.
	 */
	public static function set_facade_application( $app ) {
		static::$app = $app;
	}

	/**
	 * Get the registered name of the component
	 *
	 * @throws \Exception If the facade accessor is not implemented.
	 */
	protected static function get_facade_accessor() {
		throw new \Exception( esc_html__( 'Facade does not implement get_facade_accessor method.', 'figarts-skeleton' ) );
	}

	/**
	 * Get the root object behind the facade
	 */
	public static function get_facade_root() {
		return static::resolve_facade_instance( static::get_facade_accessor() );
	}

	/**
	 * Resolve the facade root instance from the container
	 *
	 * @param string|object $name The name of the facade or an object instance.
	 */
	protected static function resolve_facade_instance( $name ) {
		if ( is_object( $name ) ) {
			return $name;
		}

		if ( isset( static::$resolved[ $name ] ) ) {
			return static::$resolved[ $name ];
		}

		static::$resolved[ $name ] = static::get_facade_application()->make( $name );
		return static::$resolved[ $name ];
	}

	/**
	 * Handle dynamic, static calls to the object
	 *
	 * @param string $method The method name.
	 * @param array  $args   The method arguments.
	 * @throws \Exception If the facade root has not been set.
	 */
	public static function __callStatic( $method, $args ) {
		$instance = static::get_facade_root();

		if ( ! $instance ) {
			throw new \Exception( esc_html__( 'A facade root has not been set.', 'figarts-skeleton' ) );
		}

		return $instance->$method( ...$args );
	}
}
