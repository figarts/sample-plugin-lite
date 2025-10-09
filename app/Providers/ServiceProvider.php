<?php

namespace Figarts\Skeleton\Providers;

use Figarts\Skeleton\Application;

/**
 * Base Service Provider
 * 
 * All service providers should extend this class
 */
abstract class ServiceProvider
{
    /**
     * The application instance
     */
    protected $app;

    /**
     * Create a new service provider instance
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    /**
     * Register any application services
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services
     */
    public function boot()
    {
        //
    }
}
