<?php

namespace Figarts\Skeleton\Services;

/**
 * Asset Service
 * 
 * Provides a clean way to enqueue scripts and styles
 */
class AssetService
{
    /**
     * The registered assets
     */
    protected $assets = [];

    /**
     * Enqueue a script
     */
    public function script($handle, $src = '', $deps = [], $ver = false, $in_footer = false)
    {
        wp_enqueue_script($handle, $src, $deps, $ver, $in_footer);
        
        $this->assets[] = [
            'type' => 'script',
            'handle' => $handle,
            'src' => $src,
            'deps' => $deps,
            'ver' => $ver,
            'in_footer' => $in_footer
        ];
        
        return $this;
    }

    /**
     * Enqueue a style
     */
    public function style($handle, $src = '', $deps = [], $ver = false, $media = 'all')
    {
        wp_enqueue_style($handle, $src, $deps, $ver, $media);
        
        $this->assets[] = [
            'type' => 'style',
            'handle' => $handle,
            'src' => $src,
            'deps' => $deps,
            'ver' => $ver,
            'media' => $media
        ];
        
        return $this;
    }

    /**
     * Localize a script
     */
    public function localize($handle, $object_name, $l10n)
    {
        wp_localize_script($handle, $object_name, $l10n);
        
        $this->assets[] = [
            'type' => 'localize',
            'handle' => $handle,
            'object_name' => $object_name,
            'l10n' => $l10n
        ];
        
        return $this;
    }

    /**
     * Get all registered assets
     */
    public function getAssets()
    {
        return $this->assets;
    }
}
