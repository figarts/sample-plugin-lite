<?php

namespace Figarts\Skeleton\Container;

use ReflectionClass;
use ReflectionParameter;

/**
 * Service Container
 * 
 * A simple dependency injection container inspired by Laravel's container.
 */
class Container
{
    /**
     * The container's bindings
     */
    protected $bindings = [];

    /**
     * The container's shared instances
     */
    protected $instances = [];

    /**
     * The registered type aliases
     */
    protected $aliases = [];

    /**
     * Bind a service in the container
     */
    public function bind($abstract, $concrete = null, $shared = false)
    {
        $this->bindings[$abstract] = [
            'concrete' => $concrete,
            'shared' => $shared,
        ];
    }

    /**
     * Bind a shared instance in the container
     */
    public function singleton($abstract, $concrete = null)
    {
        $this->bind($abstract, $concrete, true);
    }

    /**
     * Register an existing instance as shared
     */
    public function instance($abstract, $instance)
    {
        $this->instances[$abstract] = $instance;
    }

    /**
     * Resolve a service from the container
     */
    public function make($abstract, $parameters = [])
    {
        // If we have an instance, return it
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        // Get the concrete implementation
        $concrete = $this->getConcrete($abstract);

        // If the concrete is a closure or callable, call it
        if (is_callable($concrete)) {
            return $concrete($this, $parameters);
        }

        // If the concrete is a class name, instantiate it
        if (is_string($concrete) && class_exists($concrete)) {
            return $this->build($concrete, $parameters);
        }

        // If the concrete is null, try to build the abstract
        if ($concrete === null) {
            return $this->build($abstract, $parameters);
        }

        return $concrete;
    }

    /**
     * Get the concrete implementation for an abstract
     */
    protected function getConcrete($abstract)
    {
        if (isset($this->bindings[$abstract])) {
            return $this->bindings[$abstract]['concrete'];
        }

        return $abstract;
    }

    /**
     * Build a concrete instance
     */
    protected function build($concrete, $parameters = [])
    {
        if ($concrete instanceof \Closure) {
            return $concrete($this, $parameters);
        }

        $reflector = new ReflectionClass($concrete);

        if (!$reflector->isInstantiable()) {
            throw new \Exception("Target [$concrete] is not instantiable.");
        }

        $constructor = $reflector->getConstructor();

        if (is_null($constructor)) {
            return new $concrete;
        }

        $dependencies = $constructor->getParameters();
        $instances = $this->resolveDependencies($dependencies, $parameters);

        return $reflector->newInstanceArgs($instances);
    }

    /**
     * Resolve all of the dependencies from the ReflectionParameters
     */
    protected function resolveDependencies(array $dependencies, $parameters = [])
    {
        $results = [];

        foreach ($dependencies as $dependency) {
            $result = $this->resolveDependency($dependency, $parameters);
            $results[] = $result;
        }

        return $results;
    }

    /**
     * Resolve a single dependency
     */
    protected function resolveDependency(ReflectionParameter $dependency, $parameters = [])
    {
        $name = $dependency->getName();

        // If we have a parameter override, use it
        if (array_key_exists($name, $parameters)) {
            return $parameters[$name];
        }

        // If the dependency has a type hint, try to resolve it
        if ($dependency->getType() && !$dependency->getType()->isBuiltin()) {
            $type = $dependency->getType()->getName();
            return $this->make($type);
        }

        // If the dependency has a default value, use it
        if ($dependency->isDefaultValueAvailable()) {
            return $dependency->getDefaultValue();
        }

        throw new \Exception("Unresolvable dependency resolving [$name] in class {$dependency->getDeclaringClass()->getName()}");
    }

    /**
     * Check if the container has a binding
     */
    public function bound($abstract)
    {
        return isset($this->bindings[$abstract]) || isset($this->instances[$abstract]);
    }

    /**
     * Alias a type to a different name
     */
    public function alias($abstract, $alias)
    {
        $this->aliases[$alias] = $abstract;
    }
}
