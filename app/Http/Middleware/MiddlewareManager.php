<?php

namespace Figarts\Skeleton\Http\Middleware;

use Figarts\Skeleton\Application;
use Figarts\Skeleton\Http\Request;
use Figarts\Skeleton\Http\Response;

/**
 * Middleware Manager
 * 
 * Provides Laravel-like middleware functionality
 */
class MiddlewareManager
{
    /**
     * The application instance
     */
    protected $app;

    /**
     * The registered middleware
     */
    protected $middleware = [];

    /**
     * The middleware groups
     */
    protected $middlewareGroups = [];

    /**
     * Create a new middleware manager instance
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    /**
     * Register middleware
     */
    public function register($name, $middleware)
    {
        $this->middleware[$name] = $middleware;
    }

    /**
     * Register a middleware group
     */
    public function group($name, array $middleware)
    {
        $this->middlewareGroups[$name] = $middleware;
    }

    /**
     * Run middleware
     */
    public function run($middleware, Request $request, $next = null)
    {
        if (is_string($middleware)) {
            $middleware = $this->resolve($middleware);
        }

        if (is_array($middleware)) {
            return $this->runGroup($middleware, $request, $next);
        }

        if (is_callable($middleware)) {
            return $middleware($request, $next);
        }

        if (is_string($middleware) && class_exists($middleware)) {
            $instance = $this->app->make($middleware);
            return $instance->handle($request, $next);
        }

        throw new \Exception("Unable to resolve middleware: {$middleware}");
    }

    /**
     * Run a group of middleware
     */
    protected function runGroup(array $middleware, Request $request, $next = null)
    {
        $stack = array_reverse($middleware);
        
        foreach ($stack as $middleware) {
            $next = function ($request) use ($middleware, $next) {
                return $this->run($middleware, $request, $next);
            };
        }

        return $next($request);
    }

    /**
     * Resolve middleware by name
     */
    protected function resolve($name)
    {
        if (isset($this->middleware[$name])) {
            return $this->middleware[$name];
        }

        if (isset($this->middlewareGroups[$name])) {
            return $this->middlewareGroups[$name];
        }

        return $name;
    }
}
