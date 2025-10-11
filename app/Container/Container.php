<?php
/**
 * Dependency Injection Container
 *
 * @package Figarts_Skeleton
 */

namespace Figarts\Skeleton\Container;

use ReflectionClass;
use ReflectionParameter;

/**
 * Service Container
 *
 * A simple dependency injection container inspired by Laravel's container.
 */
class Container {

	/**
	 * The container's bindings
	 *
	 * @var array
	 */
	protected $bindings = [];

	/**
	 * The container's shared instances
	 *
	 * @var array
	 */
	protected $instances = [];

	/**
	 * The registered type aliases
	 *
	 * @var array
	 */
	protected $aliases = [];

	/**
	 * Bind a service in the container
	 *
	 * @param string $abstract_type The abstract type.
	 * @param mixed  $concrete      The concrete implementation.
	 * @param bool   $shared        Whether to share the instance.
	 */
	public function bind( $abstract_type, $concrete = null, $shared = false ) {
		$this->bindings[ $abstract_type ] = [
			'concrete' => $concrete,
			'shared'   => $shared,
		];
	}

	/**
	 * Bind a shared instance in the container
	 *
	 * @param string $abstract_type The abstract type.
	 * @param mixed  $concrete      The concrete implementation.
	 */
	public function singleton( $abstract_type, $concrete = null ) {
		$this->bind( $abstract_type, $concrete, true );
	}

	/**
	 * Register an existing instance as shared
	 *
	 * @param string $abstract_type The abstract type.
	 * @param mixed  $instance      The instance to register.
	 */
	public function instance( $abstract_type, $instance ) {
		$this->instances[ $abstract_type ] = $instance;
	}

	/**
	 * Resolve a service from the container
	 *
	 * @param string $abstract_type The abstract type to resolve.
	 * @param array  $parameters    Parameters to pass to the constructor.
	 */
	public function make( $abstract_type, $parameters = [] ) {
		// If we have an instance, return it
		if ( isset( $this->instances[ $abstract_type ] ) ) {
			return $this->instances[ $abstract_type ];
		}

		// Get the concrete implementation
		$concrete = $this->get_concrete( $abstract_type );

		// Build the instance
		$object = null;

		// If the concrete is a closure or callable, call it
		if ( is_callable( $concrete ) ) {
			$object = $concrete( $this, $parameters );
		} elseif ( is_string( $concrete ) && class_exists( $concrete ) ) {
			// If the concrete is a class name, instantiate it
			$object = $this->build( $concrete, $parameters );
		} elseif ( null === $concrete ) {
			// If the concrete is null, try to build the abstract
			$object = $this->build( $abstract_type, $parameters );
		} else {
			$object = $concrete;
		}

		// If this is a shared binding, cache the instance
		if ( isset( $this->bindings[ $abstract_type ]['shared'] ) && $this->bindings[ $abstract_type ]['shared'] ) {
			$this->instances[ $abstract_type ] = $object;
		}

		return $object;
	}

	/**
	 * Get the concrete implementation for an abstract
	 *
	 * @param string $abstract_type The abstract type.
	 */
	protected function get_concrete( $abstract_type ) {
		if ( isset( $this->bindings[ $abstract_type ] ) ) {
			return $this->bindings[ $abstract_type ]['concrete'];
		}

		return $abstract_type;
	}

	/**
	 * Build a concrete instance
	 *
	 * @param mixed $concrete   The concrete implementation.
	 * @param array $parameters Parameters to pass to the constructor.
	 * @throws \Exception If the target is not instantiable.
	 */
	protected function build( $concrete, $parameters = [] ) {
		if ( $concrete instanceof \Closure ) {
			return $concrete( $this, $parameters );
		}

		$reflector = new ReflectionClass( $concrete );

		if ( ! $reflector->isInstantiable() ) {
			/* translators: %s: The class name that cannot be instantiated */
			throw new \Exception( sprintf( esc_html__( 'Target [%s] is not instantiable.', 'figarts-skeleton' ), esc_html( $concrete ) ) );
		}

		$constructor = $reflector->getConstructor();

		if ( is_null( $constructor ) ) {
			return new $concrete();
		}

		$dependencies = $constructor->getParameters();
		$instances    = $this->resolve_dependencies( $dependencies, $parameters );

		return $reflector->newInstanceArgs( $instances );
	}

	/**
	 * Resolve all of the dependencies from the ReflectionParameters
	 *
	 * @param array $dependencies ReflectionParameter instances.
	 * @param array $parameters   Parameters to pass to the constructor.
	 */
	protected function resolve_dependencies( array $dependencies, $parameters = [] ) {
		$results = [];

		foreach ( $dependencies as $dependency ) {
			$result    = $this->resolve_dependency( $dependency, $parameters );
			$results[] = $result;
		}

		return $results;
	}

	/**
	 * Resolve a single dependency
	 *
	 * @param ReflectionParameter $dependency The dependency to resolve.
	 * @param array               $parameters  Parameters to pass to the constructor.
	 * @throws \Exception If the dependency cannot be resolved.
	 */
	protected function resolve_dependency( ReflectionParameter $dependency, $parameters = [] ) {
		$name = $dependency->getName();

		// If we have a parameter override, use it
		if ( array_key_exists( $name, $parameters ) ) {
			return $parameters[ $name ];
		}

		// If the dependency has a type hint, try to resolve it
		if ( $dependency->getType() && ! $dependency->getType()->isBuiltin() ) {
			$type = $dependency->getType()->getName();
			return $this->make( $type );
		}

		// If the dependency has a default value, use it
		if ( $dependency->isDefaultValueAvailable() ) {
			return $dependency->getDefaultValue();
		}

		$class_name = $dependency->getDeclaringClass()->getName();
		/* translators: 1: The dependency name, 2: The class name */
		throw new \Exception( sprintf( esc_html__( 'Unresolvable dependency resolving [%1$s] in class %2$s', 'figarts-skeleton' ), esc_html( $name ), esc_html( $class_name ) ) );
	}

	/**
	 * Check if the container has a binding
	 *
	 * @param string $abstract_type The abstract type.
	 */
	public function bound( $abstract_type ) {
		return isset( $this->bindings[ $abstract_type ] ) || isset( $this->instances[ $abstract_type ] );
	}

	/**
	 * Alias a type to a different name
	 *
	 * @param string $abstract_type The abstract type.
	 * @param string $alias         The alias name.
	 */
	public function alias( $abstract_type, $alias ) {
		$this->aliases[ $alias ] = $abstract_type;
	}
}
