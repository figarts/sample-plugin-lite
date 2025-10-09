<?php

namespace Figarts\Skeleton\Facades;

use Figarts\Skeleton\Application;

/**
 * Base Facade Class
 * 
 * Provides Laravel-like facade functionality
 */
abstract class Facade
{
    /**
     * The application instance
     */
    protected static $app;

    /**
     * The resolved object instances
     */
    protected static $resolved = [];

    /**
     * Get the application instance
     */
    public static function getFacadeApplication()
    {
        return static::$app ?: Application::getInstance();
    }

    /**
     * Set the application instance
     */
    public static function setFacadeApplication($app)
    {
        static::$app = $app;
    }

    /**
     * Get the registered name of the component
     */
    protected static function getFacadeAccessor()
    {
        throw new \Exception('Facade does not implement getFacadeAccessor method.');
    }

    /**
     * Get the root object behind the facade
     */
    public static function getFacadeRoot()
    {
        return static::resolveFacadeInstance(static::getFacadeAccessor());
    }

    /**
     * Resolve the facade root instance from the container
     */
    protected static function resolveFacadeInstance($name)
    {
        if (is_object($name)) {
            return $name;
        }

        if (isset(static::$resolved[$name])) {
            return static::$resolved[$name];
        }

        return static::$resolved[$name] = static::getFacadeApplication()->make($name);
    }

    /**
     * Handle dynamic, static calls to the object
     */
    public static function __callStatic($method, $args)
    {
        $instance = static::getFacadeRoot();

        if (!$instance) {
            throw new \Exception('A facade root has not been set.');
        }

        return $instance->$method(...$args);
    }
}
