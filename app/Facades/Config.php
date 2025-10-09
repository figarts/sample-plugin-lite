<?php

namespace Figarts\Skeleton\Facades;

/**
 * Configuration Facade
 */
class Config extends Facade
{
    /**
     * Get the registered name of the component
     */
    protected static function getFacadeAccessor()
    {
        return 'config';
    }
}
