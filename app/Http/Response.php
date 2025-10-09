<?php

namespace Figarts\Skeleton\Http;

/**
 * HTTP Response Class
 * 
 * Provides a Laravel-like response object for WordPress
 */
class Response
{
    /**
     * The response content
     */
    protected $content;

    /**
     * The response status code
     */
    protected $status;

    /**
     * The response headers
     */
    protected $headers = [];

    /**
     * Create a new response instance
     */
    public function __construct($content = '', $status = 200, $headers = [])
    {
        $this->content = $content;
        $this->status = $status;
        $this->headers = $headers;
    }

    /**
     * Create a new response instance
     */
    public static function make($content = '', $status = 200, $headers = [])
    {
        return new static($content, $status, $headers);
    }

    /**
     * Create a JSON response
     */
    public static function json($data, $status = 200, $headers = [])
    {
        $headers['Content-Type'] = 'application/json';
        return new static(json_encode($data), $status, $headers);
    }

    /**
     * Create a redirect response
     */
    public static function redirect($url, $status = 302, $headers = [])
    {
        $headers['Location'] = $url;
        return new static('', $status, $headers);
    }

    /**
     * Get the response content
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * Set the response content
     */
    public function setContent($content)
    {
        $this->content = $content;
        return $this;
    }

    /**
     * Get the response status code
     */
    public function getStatusCode()
    {
        return $this->status;
    }

    /**
     * Set the response status code
     */
    public function setStatusCode($status)
    {
        $this->status = $status;
        return $this;
    }

    /**
     * Get the response headers
     */
    public function getHeaders()
    {
        return $this->headers;
    }

    /**
     * Set a response header
     */
    public function header($name, $value)
    {
        $this->headers[$name] = $value;
        return $this;
    }

    /**
     * Set multiple response headers
     */
    public function withHeaders(array $headers)
    {
        $this->headers = array_merge($this->headers, $headers);
        return $this;
    }

    /**
     * Send the response
     */
    public function send()
    {
        // Set status code
        http_response_code($this->status);
        
        // Set headers
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }
        
        // Output content
        echo $this->content;
        
        return $this;
    }

    /**
     * Check if the response is successful
     */
    public function isSuccessful()
    {
        return $this->status >= 200 && $this->status < 300;
    }

    /**
     * Check if the response is a redirect
     */
    public function isRedirect()
    {
        return $this->status >= 300 && $this->status < 400;
    }

    /**
     * Check if the response is a client error
     */
    public function isClientError()
    {
        return $this->status >= 400 && $this->status < 500;
    }

    /**
     * Check if the response is a server error
     */
    public function isServerError()
    {
        return $this->status >= 500;
    }
}
