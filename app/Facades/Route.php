<?php

namespace Figarts\Skeleton\Facades;

/**
 * Route Facade
 */
class Route extends Facade
{
    /**
     * Get the registered name of the component
     */
    protected static function getFacadeAccessor()
    {
        return 'router';
    }
}
