<?php

namespace Figarts\Skeleton\Providers;

use Figarts\Skeleton\Database\DatabaseManager;

/**
 * Database Service Provider
 */
class DatabaseServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider
     */
    public function register()
    {
        $this->app->getContainer()->singleton('db', function ($app) {
            return new DatabaseManager($app);
        });
    }
}
