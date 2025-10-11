<?php
/**
 * Plugin Name: Figarts Skeleton
 * Plugin URI: https://figarts.com
 * Description: A premium modern WordPress skeleton plugin with Laravel-inspired architecture for Figarts projects.
 * Version: 1.0.0
 * Author: Figarts
 * Author URI: https://figarts.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: figarts-skeleton
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 * Network: false
 *
 * @package Figarts_Skeleton
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'FIGARTS_SKELETON_VERSION', '1.0.0' );
define( 'FIGARTS_SKELETON_PLUGIN_FILE', __FILE__ );
define( 'FIGARTS_SKELETON_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FIGARTS_SKELETON_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'FIGARTS_SKELETON_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Autoloader
require_once FIGARTS_SKELETON_PLUGIN_DIR . 'bootstrap/autoloader.php';

// Bootstrap the application
$figarts_app = \Figarts\Skeleton\Application::boot();
