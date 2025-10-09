<?php

namespace Figarts\Skeleton\Routing;

use Figarts\Skeleton\Container\Container;
use Figarts\Skeleton\Http\Request;
use Figarts\Skeleton\Http\Response;

/**
 * Router Class
 * 
 * Provides Laravel-like routing functionality for WordPress
 */
class Router
{
    /**
     * The container instance
     */
    protected $container;

    /**
     * The registered routes
     */
    protected $routes = [];

    /**
     * The route groups
     */
    protected $groupStack = [];

    /**
     * The current route group
     */
    protected $currentGroup = [];

    /**
     * Create a new router instance
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * Register a GET route
     */
    public function get($uri, $action)
    {
        return $this->addRoute(['GET'], $uri, $action);
    }

    /**
     * Register a POST route
     */
    public function post($uri, $action)
    {
        return $this->addRoute(['POST'], $uri, $action);
    }

    /**
     * Register a PUT route
     */
    public function put($uri, $action)
    {
        return $this->addRoute(['PUT'], $uri, $action);
    }

    /**
     * Register a PATCH route
     */
    public function patch($uri, $action)
    {
        return $this->addRoute(['PATCH'], $uri, $action);
    }

    /**
     * Register a DELETE route
     */
    public function delete($uri, $action)
    {
        return $this->addRoute(['DELETE'], $uri, $action);
    }

    /**
     * Register a route that responds to any HTTP verb
     */
    public function any($uri, $action)
    {
        return $this->addRoute(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], $uri, $action);
    }

    /**
     * Register a route with the given attributes
     */
    public function addRoute($methods, $uri, $action)
    {
        $route = $this->createRoute($methods, $uri, $action);
        
        $this->routes[] = $route;
        
        return $route;
    }

    /**
     * Create a new route instance
     */
    protected function createRoute($methods, $uri, $action)
    {
        return new Route($methods, $uri, $action);
    }

    /**
     * Create a route group
     */
    public function group(array $attributes, $routes)
    {
        $this->updateGroupStack($attributes);
        
        $this->loadRoutes($routes);
        
        array_pop($this->groupStack);
    }

    /**
     * Update the group stack with the given attributes
     */
    protected function updateGroupStack(array $attributes)
    {
        if (!empty($this->groupStack)) {
            $attributes = $this->mergeGroup($attributes, end($this->groupStack));
        }
        
        $this->groupStack[] = $attributes;
    }

    /**
     * Merge the given group attributes
     */
    public function mergeGroup($new, $old)
    {
        $new['namespace'] = static::formatUses($new, $old);
        $new['prefix'] = static::formatPrefix($new, $old);
        $new['middleware'] = static::formatMiddleware($new, $old);
        
        return $new;
    }

    /**
     * Format the uses attribute
     */
    protected static function formatUses($new, $old)
    {
        if (isset($new['namespace'])) {
            return isset($old['namespace']) && strpos($new['namespace'], '\\') !== 0
                ? trim($old['namespace'], '\\') . '\\' . trim($new['namespace'], '\\')
                : trim($new['namespace'], '\\');
        }
        
        return $old['namespace'] ?? null;
    }

    /**
     * Format the prefix attribute
     */
    protected static function formatPrefix($new, $old)
    {
        $old = $old['prefix'] ?? null;
        
        if (isset($new['prefix'])) {
            return trim($old, '/') . '/' . trim($new['prefix'], '/');
        }
        
        return $old;
    }

    /**
     * Format the middleware attribute
     */
    protected static function formatMiddleware($new, $old)
    {
        if (isset($new['middleware'])) {
            return isset($old['middleware'])
                ? array_merge((array) $old['middleware'], (array) $new['middleware'])
                : (array) $new['middleware'];
        }
        
        return $old['middleware'] ?? [];
    }

    /**
     * Load the provided routes
     */
    protected function loadRoutes($routes)
    {
        if ($routes instanceof \Closure) {
            $routes($this);
        } else {
            require $routes;
        }
    }

    /**
     * Dispatch the request to the application
     */
    public function dispatch(Request $request)
    {
        $route = $this->findRoute($request);
        
        if ($route) {
            return $this->runRoute($route, $request);
        }
        
        return new Response('Route not found', 404);
    }

    /**
     * Find the route matching the request
     */
    protected function findRoute(Request $request)
    {
        foreach ($this->routes as $route) {
            if ($route->matches($request)) {
                return $route;
            }
        }
        
        return null;
    }

    /**
     * Run the given route
     */
    protected function runRoute(Route $route, Request $request)
    {
        $action = $route->getAction();
        
        if (is_string($action)) {
            return $this->runController($action, $request);
        }
        
        if (is_callable($action)) {
            return $this->runCallable($action, $request);
        }
        
        return new Response('Invalid route action', 500);
    }

    /**
     * Run a controller action
     */
    protected function runController($action, Request $request)
    {
        list($controller, $method) = explode('@', $action);
        
        $controller = $this->container->make($controller);
        
        return $controller->$method($request);
    }

    /**
     * Run a callable action
     */
    protected function runCallable($action, Request $request)
    {
        return $action($request);
    }

    /**
     * Get all registered routes
     */
    public function getRoutes()
    {
        return $this->routes;
    }
}
