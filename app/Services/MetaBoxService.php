<?php

namespace Figarts\Skeleton\Services;

/**
 * Meta Box Service
 * 
 * Provides a clean way to register meta boxes
 */
class MetaBoxService
{
    /**
     * The registered meta boxes
     */
    protected $metaBoxes = [];

    /**
     * Register a meta box
     */
    public function register($id, $title, $callback, $screen = null, $context = 'advanced', $priority = 'default', $callback_args = null)
    {
        add_meta_box($id, $title, $callback, $screen, $context, $priority, $callback_args);
        
        $this->metaBoxes[] = [
            'id' => $id,
            'title' => $title,
            'callback' => $callback,
            'screen' => $screen,
            'context' => $context,
            'priority' => $priority,
            'callback_args' => $callback_args
        ];
        
        return $this;
    }

    /**
     * Get all registered meta boxes
     */
    public function getMetaBoxes()
    {
        return $this->metaBoxes;
    }
}
