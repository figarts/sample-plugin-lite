<?php

namespace Figarts\Skeleton\Providers;

use Figarts\Skeleton\Config\Config;

/**
 * Configuration Service Provider
 */
class ConfigServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider
     */
    public function register()
    {
        $this->app->getContainer()->singleton('config', function ($app) {
            return new Config($app->configPath());
        });
    }
}
