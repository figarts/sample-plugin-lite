<?php

namespace MyTest\MyPlugin\Facades;

/**
 * Application Facade
 */
class App extends Facade
{
    /**
     * Get the registered name of the component
     */
    protected static function getFacadeAccessor()
    {
        return 'app';
    }
}
