<?php

namespace Figarts\Skeleton\Http\Controllers;

use Figarts\Skeleton\Http\Request;
use Figarts\Skeleton\Http\Response;

/**
 * Base Controller Class
 * 
 * All controllers should extend this class
 */
abstract class Controller
{
    /**
     * Handle an incoming request
     */
    public function __invoke(Request $request)
    {
        // This method can be overridden in child controllers
    }

    /**
     * Return a JSON response
     */
    protected function json($data, $status = 200)
    {
        return Response::json($data, $status);
    }

    /**
     * Return a redirect response
     */
    protected function redirect($url, $status = 302)
    {
        return Response::redirect($url, $status);
    }

    /**
     * Return a view response
     */
    protected function view($view, $data = [])
    {
        // View functionality removed as requested
        return new Response('View functionality not available');
    }
}
