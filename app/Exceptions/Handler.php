<?php

namespace Figarts\Skeleton\Exceptions;

use Figarts\Skeleton\Http\Response;

/**
 * Exception Handler
 * 
 * Handles exceptions in a Laravel-like manner
 */
class Handler
{
    /**
     * Handle an exception
     */
    public function handle(\Exception $exception)
    {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            return new Response([
                'error' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString()
            ], 500);
        }

        return new Response('An error occurred', 500);
    }
}
