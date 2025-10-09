<?php

namespace Figarts\Skeleton\Http\Middleware;

use Figarts\Skeleton\Http\Request;
use Figarts\Skeleton\Http\Response;

/**
 * Base Middleware Class
 * 
 * All middleware should extend this class
 */
abstract class Middleware
{
    /**
     * Handle an incoming request
     */
    abstract public function handle(Request $request, $next);

    /**
     * Get the response after the request has been processed
     */
    protected function next(Request $request, $next)
    {
        if ($next) {
            return $next($request);
        }

        return new Response();
    }
}
