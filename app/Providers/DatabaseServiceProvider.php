<?php

namespace Figarts\Skeleton\Providers;

use Figarts\Skeleton\Database\DatabaseManager;
use Figarts\Skeleton\Database\Migrations\MigrationManager;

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

        $this->app->getContainer()->singleton('migration', function ($app) {
            return new MigrationManager($app);
        });
    }
}
