<?php

namespace Figarts\Skeleton\Services;

/**
 * Post Type Service
 * 
 * Provides a clean way to register custom post types
 */
class PostTypeService
{
    /**
     * The registered post types
     */
    protected $postTypes = [];

    /**
     * Register a custom post type
     */
    public function register($post_type, $args = [])
    {
        $defaults = [
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_rest' => true,
            'supports' => ['title', 'editor', 'thumbnail'],
            'has_archive' => true,
        ];

        $args = array_merge($defaults, $args);
        
        register_post_type($post_type, $args);
        
        $this->postTypes[$post_type] = $args;
        
        return $this;
    }

    /**
     * Get all registered post types
     */
    public function getPostTypes()
    {
        return $this->postTypes;
    }
}
