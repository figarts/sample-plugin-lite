<?php

namespace Figarts\Skeleton\Facades;

/**
 * Post Types Facade
 */
class PostTypes extends Facade
{
    /**
     * Get the registered name of the component
     */
    protected static function getFacadeAccessor()
    {
        return 'post_types';
    }
}
