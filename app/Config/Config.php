<?php

namespace Figarts\Skeleton\Config;

/**
 * Configuration Manager
 * 
 * Provides Laravel-like configuration management
 */
class Config
{
    /**
     * The configuration items
     */
    protected $items = [];

    /**
     * The configuration path
     */
    protected $path;

    /**
     * Create a new configuration instance
     */
    public function __construct($path)
    {
        $this->path = $path;
        $this->loadConfigurationFiles();
    }

    /**
     * Load all configuration files
     */
    protected function loadConfigurationFiles()
    {
        if (!is_dir($this->path)) {
            return;
        }

        $files = glob($this->path . '/*.php');

        foreach ($files as $file) {
            $key = basename($file, '.php');
            $this->items[$key] = require $file;
        }
    }

    /**
     * Get a configuration value
     */
    public function get($key, $default = null)
    {
        $keys = explode('.', $key);
        $value = $this->items;

        foreach ($keys as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * Set a configuration value
     */
    public function set($key, $value)
    {
        $keys = explode('.', $key);
        $config = &$this->items;

        foreach ($keys as $segment) {
            if (!isset($config[$segment]) || !is_array($config[$segment])) {
                $config[$segment] = [];
            }
            $config = &$config[$segment];
        }

        $config = $value;
    }

    /**
     * Check if a configuration key exists
     */
    public function has($key)
    {
        $keys = explode('.', $key);
        $value = $this->items;

        foreach ($keys as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return false;
            }
            $value = $value[$segment];
        }

        return true;
    }

    /**
     * Get all configuration items
     */
    public function all()
    {
        return $this->items;
    }
}
