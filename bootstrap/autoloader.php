<?php

/**
 * PSR-4 Autoloader for Figarts Skeleton Plugin
 * 
 * This autoloader follows PSR-4 standards and provides
 * Laravel-like namespace mapping for WordPress plugins.
 */

spl_autoload_register(function ($class) {
    // Project-specific namespace prefix
    $prefix = 'Figarts\\Skeleton\\';
    
    // Base directory for the namespace prefix
    $base_dir = FIGARTS_SKELETON_PLUGIN_DIR . 'app/';
    
    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // No, move to the next registered autoloader
        return;
    }
    
    // Get the relative class name
    $relative_class = substr($class, $len);
    
    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

// Load Composer autoloader if it exists
if (file_exists(FIGARTS_SKELETON_PLUGIN_DIR . 'vendor/autoload.php')) {
    require_once FIGARTS_SKELETON_PLUGIN_DIR . 'vendor/autoload.php';
}
