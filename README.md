# Figarts Skeleton Plugin

A premium modern WordPress skeleton plugin with Laravel-inspired architecture for Figarts projects. Designed to be WordPress-native while providing familiar patterns for Laravel developers.

## Features

- **Laravel-like Architecture**: Familiar structure for Laravel developers
- **Service Container**: Dependency injection and service management
- **WordPress-Native**: Built around WordPress hooks, post types, and taxonomies
- **Database Layer**: Query builder and Eloquent-like models
- **Hook Management**: Clean WordPress hook registration
- **Post Types & Taxonomies**: Easy custom post type and taxonomy registration
- **Meta Boxes**: Simple meta box management
- **Asset Management**: Script and style enqueueing
- **Configuration Management**: Centralized configuration
- **Facades**: Laravel-style facades for easy access

## Installation

1. Upload the plugin to your WordPress plugins directory
2. Activate the plugin through the WordPress admin
3. The plugin will automatically bootstrap and register its services

## Quick Start

### Basic Usage

```php
// Access the application
$app = \Figarts\Skeleton\Application::getInstance();

// Use facades
use Figarts\Skeleton\Facades\Hooks;
use Figarts\Skeleton\Facades\PostTypes;
use Figarts\Skeleton\Facades\DB;

// WordPress hooks
Hooks::action('wp_head', function() {
    echo '<!-- Custom head content -->';
});

Hooks::filter('the_title', function($title) {
    return $title . ' [Enhanced]';
});

// Custom post types
PostTypes::register('product', [
    'labels' => ['name' => 'Products'],
    'public' => true,
    'supports' => ['title', 'editor', 'thumbnail'],
]);

// Database queries
$users = DB::table('users')->where('status', 'active')->get();
```

### Creating Models

```php
namespace YourNamespace\Models;

use Figarts\Skeleton\Database\Model;

class User extends Model
{
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password'];
    
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
```

### Database Queries

```php
use Figarts\Skeleton\Facades\DB;

// Query builder
$users = DB::table('users')
    ->where('active', 1)
    ->orderBy('name')
    ->get();

// Using models
$user = User::find(1);
$user->name = 'New Name';
$user->save();
```

### WordPress Hooks

```php
use Figarts\Skeleton\Facades\Hooks;

// Actions
Hooks::action('wp_head', function() {
    echo '<meta name="custom" content="value">';
});

// Filters
Hooks::filter('the_content', function($content) {
    return $content . '<p>Custom content added!</p>';
});

// AJAX handlers
Hooks::ajax('get_data', function() {
    wp_send_json_success(['data' => 'value']);
}, true); // nopriv = true

// Shortcodes
Hooks::shortcode('my_shortcode', function($atts) {
    return '<div>Shortcode output</div>';
});
```

### Custom Post Types & Taxonomies

```php
use Figarts\Skeleton\Facades\PostTypes;
use Figarts\Skeleton\Facades\Taxonomies;

// Register post type
PostTypes::register('product', [
    'labels' => ['name' => 'Products'],
    'public' => true,
    'supports' => ['title', 'editor', 'thumbnail'],
]);

// Register taxonomy
Taxonomies::register('product_category', 'product', [
    'labels' => ['name' => 'Categories'],
    'hierarchical' => true,
]);
```

## Directory Structure

```
figarts-skeleton/
├── app/
│   ├── Application.php
│   ├── Container/
│   ├── Database/
│   ├── Facades/
│   ├── Models/
│   ├── Providers/
│   └── Services/
├── config/
├── examples/
│   ├── basic-usage.php
│   └── advanced-usage.php
└── figarts-skeleton.php
```

## Configuration

Configuration files are stored in the `config/` directory:

- `app.php` - Application configuration
- `database.php` - Database configuration

## Service Providers

The plugin includes several service providers:

- `ConfigServiceProvider` - Configuration management
- `DatabaseServiceProvider` - Database services
- `WordPressServiceProvider` - WordPress-specific services

## Facades

Available facades:

- `App` - Application instance
- `Config` - Configuration access
- `DB` - Database access
- `Hooks` - WordPress hooks management
- `PostTypes` - Custom post type registration
- `Taxonomies` - Custom taxonomy registration
- `MetaBoxes` - Meta box management
- `Assets` - Script and style enqueueing

## WordPress Integration

The plugin is designed to work seamlessly with WordPress:

- **Hooks**: Clean registration of WordPress actions and filters
- **Post Types**: Easy custom post type registration
- **Taxonomies**: Simple taxonomy management
- **Meta Boxes**: Custom meta box registration
- **Assets**: Script and style enqueueing
- **AJAX**: AJAX handler registration
- **Shortcodes**: Shortcode registration
- **Admin Menus**: Admin menu and page registration

## License

This plugin is proprietary software owned by Figarts.

## Support

For support and questions, contact the Figarts development team.
