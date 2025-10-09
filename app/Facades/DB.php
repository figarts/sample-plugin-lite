<?php

namespace Figarts\Skeleton\Facades;

/**
 * Database Facade
 */
class DB extends Facade
{
    /**
     * Get the registered name of the component
     */
    protected static function getFacadeAccessor()
    {
        return 'db';
    }
}
