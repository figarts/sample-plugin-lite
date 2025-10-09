<?php

namespace Figarts\Skeleton\Http;

/**
 * HTTP Request Class
 * 
 * Provides a Laravel-like request object for WordPress
 */
class Request
{
    /**
     * The request data
     */
    protected $data;

    /**
     * The request method
     */
    protected $method;

    /**
     * The request path
     */
    protected $path;

    /**
     * The request headers
     */
    protected $headers;

    /**
     * Create a new request instance
     */
    public function __construct()
    {
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->path = $this->getPath();
        $this->headers = $this->getHeaders();
        $this->data = $this->getData();
    }

    /**
     * Get the request method
     */
    public function method()
    {
        return $this->method;
    }

    /**
     * Get the request path
     */
    public function path()
    {
        return $this->path;
    }

    /**
     * Get the request path
     */
    protected function getPath()
    {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($path, PHP_URL_PATH);
        
        return $path ?: '/';
    }

    /**
     * Get all request data
     */
    public function all()
    {
        return $this->data;
    }

    /**
     * Get a specific input value
     */
    public function input($key = null, $default = null)
    {
        if ($key === null) {
            return $this->data;
        }
        
        return $this->data[$key] ?? $default;
    }

    /**
     * Get a specific input value with dot notation
     */
    public function get($key, $default = null)
    {
        return $this->input($key, $default);
    }

    /**
     * Get request data
     */
    protected function getData()
    {
        $data = [];
        
        // Merge GET and POST data
        $data = array_merge($_GET, $_POST);
        
        // Handle JSON input
        if ($this->isJson()) {
            $json = json_decode(file_get_contents('php://input'), true);
            if ($json) {
                $data = array_merge($data, $json);
            }
        }
        
        return $data;
    }

    /**
     * Check if the request is JSON
     */
    public function isJson()
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        return strpos($contentType, 'application/json') !== false;
    }

    /**
     * Get request headers
     */
    protected function getHeaders()
    {
        $headers = [];
        
        foreach ($_SERVER as $key => $value) {
            if (strpos($key, 'HTTP_') === 0) {
                $header = str_replace('_', '-', substr($key, 5));
                $headers[$header] = $value;
            }
        }
        
        return $headers;
    }

    /**
     * Get a specific header
     */
    public function header($name, $default = null)
    {
        return $this->headers[$name] ?? $default;
    }

    /**
     * Check if the request is AJAX
     */
    public function ajax()
    {
        return $this->header('X-Requested-With') === 'XMLHttpRequest';
    }

    /**
     * Check if the request is secure
     */
    public function secure()
    {
        return isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
    }

    /**
     * Get the request URL
     */
    public function url()
    {
        $protocol = $this->secure() ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        
        return $protocol . '://' . $host . $this->path;
    }

    /**
     * Get the full request URL
     */
    public function fullUrl()
    {
        return $this->url() . ($_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : '');
    }

    /**
     * Get the client IP address
     */
    public function ip()
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    /**
     * Check if the request has a specific input
     */
    public function has($key)
    {
        return isset($this->data[$key]);
    }

    /**
     * Check if the request has any of the given inputs
     */
    public function hasAny($keys)
    {
        foreach ((array) $keys as $key) {
            if ($this->has($key)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Check if the request has all of the given inputs
     */
    public function hasAll($keys)
    {
        foreach ((array) $keys as $key) {
            if (!$this->has($key)) {
                return false;
            }
        }
        
        return true;
    }
}
