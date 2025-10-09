<?php

/**
 * Advanced Usage Examples
 * 
 * This file demonstrates advanced patterns using the Figarts Skeleton plugin
 * with WordPress and Laravel-inspired architecture.
 */

use Figarts\Skeleton\Facades\Hooks;
use Figarts\Skeleton\Facades\PostTypes;
use Figarts\Skeleton\Facades\Taxonomies;
use Figarts\Skeleton\Facades\MetaBoxes;
use Figarts\Skeleton\Facades\Assets;
use Figarts\Skeleton\Facades\DB;
use Figarts\Skeleton\Models\User;
use Figarts\Skeleton\Models\Post;

// Example 1: Custom Service Class
class ProductService
{
    public function getFeaturedProducts($limit = 5)
    {
        return get_posts([
            'post_type' => 'product',
            'meta_key' => '_featured',
            'meta_value' => 'yes',
            'posts_per_page' => $limit,
        ]);
    }
    
    public function getProductPrice($product_id)
    {
        return get_post_meta($product_id, '_product_price', true);
    }
}

// Example 2: Service Registration
Hooks::action('init', function() {
    // Register the service in the container
    app()->getContainer()->singleton('product_service', function() {
        return new ProductService();
    });
});

// Example 3: Using the Service
Hooks::shortcode('featured_products', function($atts) {
    $productService = app()->make('product_service');
    $products = $productService->getFeaturedProducts();
    
    $output = '<div class="featured-products">';
    foreach ($products as $product) {
        $price = $productService->getProductPrice($product->ID);
        $output .= '<div class="product">';
        $output .= '<h3>' . $product->post_title . '</h3>';
        $output .= '<p>Price: $' . $price . '</p>';
        $output .= '</div>';
    }
    $output .= '</div>';
    
    return $output;
});

// Example 4: Custom Model Usage
Hooks::action('wp_ajax_create_user', function() {
    $user = User::create([
        'name' => sanitize_text_field($_POST['name']),
        'email' => sanitize_email($_POST['email']),
        'password' => wp_hash_password($_POST['password']),
    ]);
    
    wp_send_json_success([
        'message' => 'User created successfully',
        'user_id' => $user->getKey(),
    ]);
});

// Example 5: Complex Database Query
Hooks::action('wp_ajax_get_user_stats', function() {
    $user_id = intval($_POST['user_id']);
    
    // Using the query builder
    $posts_count = DB::table('posts')
        ->where('post_author', $user_id)
        ->where('post_status', 'publish')
        ->count();
    
    $comments_count = DB::table('comments')
        ->where('user_id', $user_id)
        ->where('comment_approved', 1)
        ->count();
    
    wp_send_json_success([
        'posts_count' => $posts_count,
        'comments_count' => $comments_count,
    ]);
});

// Example 6: Custom Post Type with Meta Boxes
Hooks::action('init', function() {
    // Register custom post type
    PostTypes::register('event', [
        'labels' => [
            'name' => 'Events',
            'singular_name' => 'Event',
        ],
        'public' => true,
        'has_archive' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
    ]);
    
    // Register taxonomy
    Taxonomies::register('event_category', 'event', [
        'labels' => [
            'name' => 'Event Categories',
            'singular_name' => 'Event Category',
        ],
        'hierarchical' => true,
    ]);
});

// Example 7: Meta Box with Save Handler
Hooks::action('add_meta_boxes', function() {
    MetaBoxes::register('event_details', 'Event Details', function($post) {
        $date = get_post_meta($post->ID, '_event_date', true);
        $location = get_post_meta($post->ID, '_event_location', true);
        $price = get_post_meta($post->ID, '_event_price', true);
        
        wp_nonce_field('event_meta_box', 'event_meta_box_nonce');
        
        echo '<table class="form-table">';
        echo '<tr><th><label for="event_date">Event Date</label></th>';
        echo '<td><input type="date" id="event_date" name="event_date" value="' . esc_attr($date) . '" /></td></tr>';
        echo '<tr><th><label for="event_location">Location</label></th>';
        echo '<td><input type="text" id="event_location" name="event_location" value="' . esc_attr($location) . '" /></td></tr>';
        echo '<tr><th><label for="event_price">Price</label></th>';
        echo '<td><input type="number" id="event_price" name="event_price" value="' . esc_attr($price) . '" step="0.01" /></td></tr>';
        echo '</table>';
    }, 'event');
});

// Example 8: Save Meta Box Data
Hooks::action('save_post', function($post_id) {
    if (!isset($_POST['event_meta_box_nonce']) || !wp_verify_nonce($_POST['event_meta_box_nonce'], 'event_meta_box')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (isset($_POST['event_date'])) {
        update_post_meta($post_id, '_event_date', sanitize_text_field($_POST['event_date']));
    }
    
    if (isset($_POST['event_location'])) {
        update_post_meta($post_id, '_event_location', sanitize_text_field($_POST['event_location']));
    }
    
    if (isset($_POST['event_price'])) {
        update_post_meta($post_id, '_event_price', floatval($_POST['event_price']));
    }
});

// Example 9: Custom REST API with Authentication
Hooks::action('rest_api_init', function() {
    register_rest_route('figarts/v1', '/events', [
        'methods' => 'GET',
        'callback' => function($request) {
            $events = get_posts([
                'post_type' => 'event',
                'posts_per_page' => 10,
                'meta_key' => '_event_date',
                'orderby' => 'meta_value',
                'order' => 'ASC',
            ]);
            
            $data = [];
            foreach ($events as $event) {
                $data[] = [
                    'id' => $event->ID,
                    'title' => $event->post_title,
                    'content' => $event->post_content,
                    'date' => get_post_meta($event->ID, '_event_date', true),
                    'location' => get_post_meta($event->ID, '_event_location', true),
                    'price' => get_post_meta($event->ID, '_event_price', true),
                ];
            }
            
            return rest_ensure_response($data);
        },
        'permission_callback' => function($request) {
            return current_user_can('read');
        },
    ]);
});

// Example 10: Custom Admin Page with Settings
Hooks::action('admin_menu', function() {
    add_options_page(
        'Figarts Settings',
        'Figarts',
        'manage_options',
        'figarts-settings',
        function() {
            if (isset($_POST['submit'])) {
                update_option('figarts_api_key', sanitize_text_field($_POST['api_key']));
                update_option('figarts_debug_mode', isset($_POST['debug_mode']) ? 1 : 0);
                echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
            }
            
            $api_key = get_option('figarts_api_key', '');
            $debug_mode = get_option('figarts_debug_mode', 0);
            
            echo '<div class="wrap">';
            echo '<h1>Figarts Settings</h1>';
            echo '<form method="post">';
            echo '<table class="form-table">';
            echo '<tr><th><label for="api_key">API Key</label></th>';
            echo '<td><input type="text" id="api_key" name="api_key" value="' . esc_attr($api_key) . '" /></td></tr>';
            echo '<tr><th><label for="debug_mode">Debug Mode</label></th>';
            echo '<td><input type="checkbox" id="debug_mode" name="debug_mode" value="1" ' . checked($debug_mode, 1, false) . ' /></td></tr>';
            echo '</table>';
            echo '<p class="submit"><input type="submit" name="submit" class="button-primary" value="Save Settings" /></p>';
            echo '</form>';
            echo '</div>';
        }
    );
});
