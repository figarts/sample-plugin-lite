<?php

namespace Figarts\Skeleton\Http\Middleware;

use Figarts\Skeleton\Http\Request;
use Figarts\Skeleton\Http\Response;

/**
 * Authentication Middleware
 * 
 * Example middleware for authentication
 */
class AuthMiddleware extends Middleware
{
    /**
     * Handle an incoming request
     */
    public function handle(Request $request, $next)
    {
        if (!is_user_logged_in()) {
            return new Response('Unauthorized', 401);
        }

        return $this->next($request, $next);
    }
}
