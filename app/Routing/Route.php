<?php

namespace Figarts\Skeleton\Routing;

use Figarts\Skeleton\Http\Request;

/**
 * Route Class
 * 
 * Represents a single route with its methods, URI, and action
 */
class Route
{
    /**
     * The HTTP methods the route responds to
     */
    protected $methods;

    /**
     * The route URI pattern
     */
    protected $uri;

    /**
     * The route action
     */
    protected $action;

    /**
     * The route parameters
     */
    protected $parameters = [];

    /**
     * The route middleware
     */
    protected $middleware = [];

    /**
     * Create a new route instance
     */
    public function __construct($methods, $uri, $action)
    {
        $this->methods = (array) $methods;
        $this->uri = $uri;
        $this->action = $action;
    }

    /**
     * Check if the route matches the request
     */
    public function matches(Request $request)
    {
        // Check HTTP method
        if (!in_array($request->method(), $this->methods)) {
            return false;
        }

        // Check URI pattern
        return $this->matchesUri($request->path());
    }

    /**
     * Check if the route URI matches the given path
     */
    protected function matchesUri($path)
    {
        $pattern = $this->compileRoute($this->uri);
        
        if (preg_match($pattern, $path, $matches)) {
            $this->parameters = array_slice($matches, 1);
            return true;
        }
        
        return false;
    }

    /**
     * Compile the route pattern to a regex
     */
    protected function compileRoute($uri)
    {
        // Convert route parameters to regex patterns
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $uri);
        
        return '#^' . $pattern . '$#';
    }

    /**
     * Get the route parameters
     */
    public function parameters()
    {
        return $this->parameters;
    }

    /**
     * Get a specific parameter
     */
    public function parameter($name, $default = null)
    {
        return $this->parameters[$name] ?? $default;
    }

    /**
     * Get the route action
     */
    public function getAction()
    {
        return $this->action;
    }

    /**
     * Get the route URI
     */
    public function uri()
    {
        return $this->uri;
    }

    /**
     * Get the route methods
     */
    public function methods()
    {
        return $this->methods;
    }

    /**
     * Add middleware to the route
     */
    public function middleware($middleware)
    {
        $this->middleware = array_merge($this->middleware, (array) $middleware);
        
        return $this;
    }

    /**
     * Get the route middleware
     */
    public function getMiddleware()
    {
        return $this->middleware;
    }
}
