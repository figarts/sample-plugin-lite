<?php

namespace Figarts\Skeleton\Services;

/**
 * Hook Service
 * 
 * Provides a clean way to register WordPress hooks
 */
class HookService
{
    /**
     * The registered hooks
     */
    protected $hooks = [];

    /**
     * Register a WordPress action
     */
    public function action($hook, $callback, $priority = 10, $accepted_args = 1)
    {
        add_action($hook, $callback, $priority, $accepted_args);
        
        $this->hooks[] = [
            'type' => 'action',
            'hook' => $hook,
            'callback' => $callback,
            'priority' => $priority,
            'accepted_args' => $accepted_args
        ];
        
        return $this;
    }

    /**
     * Register a WordPress filter
     */
    public function filter($hook, $callback, $priority = 10, $accepted_args = 1)
    {
        add_filter($hook, $callback, $priority, $accepted_args);
        
        $this->hooks[] = [
            'type' => 'filter',
            'hook' => $hook,
            'callback' => $callback,
            'priority' => $priority,
            'accepted_args' => $accepted_args
        ];
        
        return $this;
    }

    /**
     * Register a shortcode
     */
    public function shortcode($tag, $callback)
    {
        add_shortcode($tag, $callback);
        
        $this->hooks[] = [
            'type' => 'shortcode',
            'tag' => $tag,
            'callback' => $callback
        ];
        
        return $this;
    }

    /**
     * Register an AJAX handler
     */
    public function ajax($action, $callback, $nopriv = false)
    {
        add_action("wp_ajax_{$action}", $callback);
        
        if ($nopriv) {
            add_action("wp_ajax_nopriv_{$action}", $callback);
        }
        
        $this->hooks[] = [
            'type' => 'ajax',
            'action' => $action,
            'callback' => $callback,
            'nopriv' => $nopriv
        ];
        
        return $this;
    }

    /**
     * Register a REST API endpoint
     */
    public function rest($namespace, $route, $args = [])
    {
        register_rest_route($namespace, $route, $args);
        
        $this->hooks[] = [
            'type' => 'rest',
            'namespace' => $namespace,
            'route' => $route,
            'args' => $args
        ];
        
        return $this;
    }

    /**
     * Register an admin menu
     */
    public function adminMenu($page_title, $menu_title, $capability, $menu_slug, $function = '', $icon_url = '', $position = null)
    {
        add_menu_page($page_title, $menu_title, $capability, $menu_slug, $function, $icon_url, $position);
        
        $this->hooks[] = [
            'type' => 'admin_menu',
            'page_title' => $page_title,
            'menu_title' => $menu_title,
            'capability' => $capability,
            'menu_slug' => $menu_slug
        ];
        
        return $this;
    }

    /**
     * Register an admin submenu
     */
    public function adminSubmenu($parent_slug, $page_title, $menu_title, $capability, $menu_slug, $function = '')
    {
        add_submenu_page($parent_slug, $page_title, $menu_title, $capability, $menu_slug, $function);
        
        $this->hooks[] = [
            'type' => 'admin_submenu',
            'parent_slug' => $parent_slug,
            'page_title' => $page_title,
            'menu_title' => $menu_title,
            'capability' => $capability,
            'menu_slug' => $menu_slug
        ];
        
        return $this;
    }

    /**
     * Get all registered hooks
     */
    public function getHooks()
    {
        return $this->hooks;
    }
}
