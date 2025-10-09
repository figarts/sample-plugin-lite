<?php

/**
 * Basic Usage Examples
 * 
 * This file demonstrates how to use the Figarts Skeleton plugin
 * with WordPress-native patterns.
 */

use Figarts\Skeleton\Facades\Hooks;
use Figarts\Skeleton\Facades\PostTypes;
use Figarts\Skeleton\Facades\Taxonomies;
use Figarts\Skeleton\Facades\MetaBoxes;
use Figarts\Skeleton\Facades\Assets;
use Figarts\Skeleton\Facades\DB;

// Example 1: Simple WordPress hooks
Hooks::action('wp_head', function() {
    echo '<!-- Figarts Skeleton Plugin Active -->';
});

Hooks::filter('the_title', function($title) {
    return $title . ' [Enhanced]';
});

// Example 2: Custom Post Type
PostTypes::register('product', [
    'labels' => [
        'name' => 'Products',
        'singular_name' => 'Product',
    ],
    'public' => true,
    'has_archive' => true,
    'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
]);

// Example 3: Custom Taxonomy
Taxonomies::register('product_category', 'product', [
    'labels' => [
        'name' => 'Product Categories',
        'singular_name' => 'Product Category',
    ],
    'hierarchical' => true,
]);

// Example 4: Meta Box
MetaBoxes::register('product_details', 'Product Details', function($post) {
    $price = get_post_meta($post->ID, '_product_price', true);
    echo '<p><label>Price: <input type="text" name="product_price" value="' . esc_attr($price) . '" /></label></p>';
}, 'product');

// Example 5: AJAX Handler
Hooks::ajax('get_product_data', function() {
    $product_id = intval($_POST['product_id']);
    $product = get_post($product_id);
    
    if ($product) {
        wp_send_json_success([
            'title' => $product->post_title,
            'content' => $product->post_content,
            'price' => get_post_meta($product_id, '_product_price', true),
        ]);
    } else {
        wp_send_json_error('Product not found');
    }
}, true); // nopriv = true

// Example 6: Shortcode
Hooks::shortcode('product_list', function($atts) {
    $atts = shortcode_atts([
        'limit' => 10,
        'category' => '',
    ], $atts);
    
    $args = [
        'post_type' => 'product',
        'posts_per_page' => $atts['limit'],
    ];
    
    if ($atts['category']) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'product_category',
                'field' => 'slug',
                'terms' => $atts['category'],
            ],
        ];
    }
    
    $products = get_posts($args);
    $output = '<div class="product-list">';
    
    foreach ($products as $product) {
        $price = get_post_meta($product->ID, '_product_price', true);
        $output .= '<div class="product-item">';
        $output .= '<h3>' . $product->post_title . '</h3>';
        $output .= '<p>Price: $' . $price . '</p>';
        $output .= '</div>';
    }
    
    $output .= '</div>';
    return $output;
});

// Example 7: Admin Menu
Hooks::adminMenu(
    'Figarts Settings',
    'Figarts',
    'manage_options',
    'figarts-settings',
    function() {
        echo '<div class="wrap"><h1>Figarts Settings</h1><p>Configure your Figarts plugin settings here.</p></div>';
    }
);

// Example 8: Enqueue Assets
Hooks::action('wp_enqueue_scripts', function() {
    Assets::style('figarts-main', plugin_dir_url(__FILE__) . 'assets/css/main.css', [], '1.0.0');
    Assets::script('figarts-main', plugin_dir_url(__FILE__) . 'assets/js/main.js', ['jquery'], '1.0.0', true);
    
    Assets::localize('figarts-main', 'figarts_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('figarts_nonce'),
    ]);
});

// Example 9: Database Query (using the query builder)
Hooks::action('init', function() {
    // Example of using the database service
    $users = DB::table('users')->where('status', 'active')->get();
    // Process users...
});

// Example 10: REST API Endpoint
Hooks::action('rest_api_init', function() {
    register_rest_route('figarts/v1', '/products', [
        'methods' => 'GET',
        'callback' => function($request) {
            $products = get_posts([
                'post_type' => 'product',
                'posts_per_page' => 10,
            ]);
            
            return rest_ensure_response($products);
        },
        'permission_callback' => '__return_true',
    ]);
});
