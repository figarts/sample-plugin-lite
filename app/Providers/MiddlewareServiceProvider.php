<?php

namespace Figarts\Skeleton\Providers;

use Figarts\Skeleton\Http\Middleware\MiddlewareManager;

/**
 * Middleware Service Provider
 */
class MiddlewareServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider
     */
    public function register()
    {
        $this->app->getContainer()->singleton('middleware', function ($app) {
            return new MiddlewareManager($app);
        });
    }
}
