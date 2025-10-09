<?php

namespace Figarts\Skeleton\Http\Middleware;

use Figarts\Skeleton\Http\Request;
use Figarts\Skeleton\Http\Response;

/**
 * CORS Middleware
 * 
 * Example middleware for handling CORS headers
 */
class CorsMiddleware extends Middleware
{
    /**
     * Handle an incoming request
     */
    public function handle(Request $request, $next)
    {
        $response = $this->next($request, $next);
        
        $response->withHeaders([
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With',
        ]);

        return $response;
    }
}
