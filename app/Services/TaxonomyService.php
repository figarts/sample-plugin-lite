<?php

namespace Figarts\Skeleton\Services;

/**
 * Taxonomy Service
 * 
 * Provides a clean way to register custom taxonomies
 */
class TaxonomyService
{
    /**
     * The registered taxonomies
     */
    protected $taxonomies = [];

    /**
     * Register a custom taxonomy
     */
    public function register($taxonomy, $object_type, $args = [])
    {
        $defaults = [
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_rest' => true,
            'hierarchical' => false,
        ];

        $args = array_merge($defaults, $args);
        
        register_taxonomy($taxonomy, $object_type, $args);
        
        $this->taxonomies[$taxonomy] = [
            'object_type' => $object_type,
            'args' => $args
        ];
        
        return $this;
    }

    /**
     * Get all registered taxonomies
     */
    public function getTaxonomies()
    {
        return $this->taxonomies;
    }
}
