<?php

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
class Application
{
    /**
     * The application instance
     */
    protected static $instance;

    /**
     * The service container
     */
    protected $container;

    /**
     * The base path of the application
     */
    protected $basePath;

    /**
     * The service providers
     */
    protected $serviceProviders = [];

    /**
     * Whether the application has been bootstrapped
     */
    protected $bootstrapped = false;

    /**
     * Boot the application
     */
    public static function boot()
    {
        if (static::$instance === null) {
            static::$instance = new static();
        }

        return static::$instance;
    }

    /**
     * Get the application instance
     */
    public static function getInstance()
    {
        return static::$instance;
    }

    /**
     * Create a new application instance
     */
    public function __construct()
    {
        $this->basePath = FIGARTS_SKELETON_PLUGIN_DIR;
        $this->container = new Container();
        
        $this->registerBaseBindings();
        $this->registerCoreServiceProviders();
        $this->bootstrap();
    }

    /**
     * Register the basic bindings in the container
     */
    protected function registerBaseBindings()
    {
        $this->container->instance('app', $this);
        $this->container->instance(Application::class, $this);
    }

    /**
     * Register all of the base service providers
     */
    protected function registerCoreServiceProviders()
    {
        $providers = [
            \Figarts\Skeleton\Providers\ConfigServiceProvider::class,
            \Figarts\Skeleton\Providers\RouteServiceProvider::class,
            \Figarts\Skeleton\Providers\ViewServiceProvider::class,
            \Figarts\Skeleton\Providers\DatabaseServiceProvider::class,
            \Figarts\Skeleton\Providers\MiddlewareServiceProvider::class,
        ];

        foreach ($providers as $provider) {
            $this->register($provider);
        }
    }

    /**
     * Register a service provider
     */
    public function register($provider)
    {
        if (is_string($provider)) {
            $provider = new $provider($this);
        }

        $provider->register();

        $this->serviceProviders[] = $provider;

        if ($this->bootstrapped) {
            $provider->boot();
        }

        return $provider;
    }

    /**
     * Bootstrap the application
     */
    protected function bootstrap()
    {
        if ($this->bootstrapped) {
            return;
        }

        // Boot all service providers
        foreach ($this->serviceProviders as $provider) {
            $provider->boot();
        }

        $this->bootstrapped = true;
    }

    /**
     * Get the service container
     */
    public function getContainer()
    {
        return $this->container;
    }

    /**
     * Get a service from the container
     */
    public function make($abstract, $parameters = [])
    {
        return $this->container->make($abstract, $parameters);
    }

    /**
     * Get the base path
     */
    public function basePath($path = '')
    {
        return $this->basePath . ($path ? DIRECTORY_SEPARATOR . $path : $path);
    }

    /**
     * Get the config path
     */
    public function configPath($path = '')
    {
        return $this->basePath('config' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
    }

    /**
     * Get the resources path
     */
    public function resourcesPath($path = '')
    {
        return $this->basePath('resources' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
    }

    /**
     * Get the app path
     */
    public function appPath($path = '')
    {
        return $this->basePath('app' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
    }
}
