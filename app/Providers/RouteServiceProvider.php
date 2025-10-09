<?php

namespace Figarts\Skeleton\Providers;

use Figarts\Skeleton\Routing\Router;

/**
 * Route Service Provider
 */
class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider
     */
    public function register()
    {
        $this->app->getContainer()->singleton('router', function ($app) {
            return new Router($app->getContainer());
        });
    }

    /**
     * Bootstrap the service provider
     */
    public function boot()
    {
        $this->loadRoutes();
    }

    /**
     * Load the application routes
     */
    protected function loadRoutes()
    {
        if (file_exists($this->app->basePath('routes/web.php'))) {
            require $this->app->basePath('routes/web.php');
        }
    }
}
