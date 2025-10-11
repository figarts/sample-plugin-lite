<?php
/**
 * Main Application Class
 *
 * @package Figarts_Skeleton
 */

namespace Figarts\Skeleton;

use Figarts\Skeleton\Container\Container;
use Figarts\Skeleton\Providers\ServiceProvider;
use Figarts\Skeleton\Exceptions\Handler;

/**
 * Main Application Class
 *
 * This is the heart of the Figarts Skeleton plugin,
 * providing Laravel-like application bootstrapping.
 */
class Application {

	/**
	 * The application instance
	 *
	 * @var Application|null
	 */
	protected static $instance;

	/**
	 * The service container
	 *
	 * @var Container
	 */
	protected $container;

	/**
	 * The base path of the application
	 *
	 * @var string
	 */
	protected $base_path;

	/**
	 * The service providers
	 *
	 * @var array
	 */
	protected $service_providers = [];

	/**
	 * Whether the application has been bootstrapped
	 *
	 * @var bool
	 */
	protected $bootstrapped = false;

	/**
	 * Boot the application
	 */
	public static function boot() {
		if ( null === static::$instance ) {
			static::$instance = new static();
		}

		return static::$instance;
	}

	/**
	 * Get the application instance
	 */
	public static function get_instance() {
		return static::$instance;
	}

	/**
	 * Create a new application instance
	 */
	public function __construct() {
		$this->base_path = FIGARTS_SKELETON_PLUGIN_DIR;
		$this->container = new Container();

		$this->register_base_bindings();
		$this->register_core_service_providers();
		$this->bootstrap();
	}

	/**
	 * Register the basic bindings in the container
	 */
	protected function register_base_bindings() {
		$this->container->instance( 'app', $this );
		$this->container->instance( self::class, $this );
	}

	/**
	 * Register all of the base service providers
	 */
	protected function register_core_service_providers() {
		$providers = [
			// Add your service providers here
		];

		foreach ( $providers as $provider ) {
			$this->register( $provider );
		}
	}

	/**
	 * Register a service provider
	 *
	 * @param ServiceProvider|string $provider The service provider instance or class name.
	 */
	public function register( $provider ) {
		if ( is_string( $provider ) ) {
			$provider = new $provider( $this );
		}

		$provider->register();

		$this->service_providers[] = $provider;

		if ( $this->bootstrapped ) {
			$provider->boot();
		}

		return $provider;
	}

	/**
	 * Bootstrap the application
	 */
	protected function bootstrap() {
		if ( $this->bootstrapped ) {
			return;
		}

		// Boot all service providers
		foreach ( $this->service_providers as $provider ) {
			$provider->boot();
		}

		$this->bootstrapped = true;
	}

	/**
	 * Get the service container
	 */
	public function get_container() {
		return $this->container;
	}

	/**
	 * Get a service from the container
	 *
	 * @param string $abstract_type The abstract type to resolve.
	 * @param array  $parameters    Optional parameters to pass to the constructor.
	 */
	public function make( $abstract_type, $parameters = [] ) {
		return $this->container->make( $abstract_type, $parameters );
	}

	/**
	 * Get the base path
	 *
	 * @param string $path Optional path to append.
	 */
	public function base_path( $path = '' ) {
		return $this->base_path . ( $path ? DIRECTORY_SEPARATOR . $path : $path );
	}

	/**
	 * Get the config path
	 *
	 * @param string $path Optional path to append.
	 */
	public function config_path( $path = '' ) {
		return $this->base_path( 'config' . ( $path ? DIRECTORY_SEPARATOR . $path : $path ) );
	}

	/**
	 * Get the resources path
	 *
	 * @param string $path Optional path to append.
	 */
	public function resources_path( $path = '' ) {
		return $this->base_path( 'resources' . ( $path ? DIRECTORY_SEPARATOR . $path : $path ) );
	}

	/**
	 * Get the app path
	 *
	 * @param string $path Optional path to append.
	 */
	public function app_path( $path = '' ) {
		return $this->base_path( 'app' . ( $path ? DIRECTORY_SEPARATOR . $path : $path ) );
	}
}
