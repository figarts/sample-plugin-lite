<?php

namespace Figarts\Skeleton\Providers;

use Figarts\Skeleton\Services\HookService;
use Figarts\Skeleton\Services\PostTypeService;
use Figarts\Skeleton\Services\TaxonomyService;
use Figarts\Skeleton\Services\MetaBoxService;
use Figarts\Skeleton\Services\AssetService;

/**
 * WordPress Service Provider
 * 
 * Registers WordPress-specific services
 */
class WordPressServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider
     */
    public function register()
    {
        $this->app->getContainer()->singleton('hooks', function ($app) {
            return new HookService();
        });

        $this->app->getContainer()->singleton('post_types', function ($app) {
            return new PostTypeService();
        });

        $this->app->getContainer()->singleton('taxonomies', function ($app) {
            return new TaxonomyService();
        });

        $this->app->getContainer()->singleton('meta_boxes', function ($app) {
            return new MetaBoxService();
        });

        $this->app->getContainer()->singleton('assets', function ($app) {
            return new AssetService();
        });
    }

    /**
     * Bootstrap the service provider
     */
    public function boot()
    {
        // Register WordPress hooks
        $this->registerHooks();
    }

    /**
     * Register WordPress hooks
     */
    protected function registerHooks()
    {
        // Example: Add custom body class
        $this->app->make('hooks')->filter('body_class', function ($classes) {
            $classes[] = 'figarts-skeleton';
            return $classes;
        });

        // Example: Add custom admin notice
        $this->app->make('hooks')->action('admin_notices', function () {
            echo '<div class="notice notice-info"><p>Figarts Skeleton Plugin is active!</p></div>';
        });
    }
}
