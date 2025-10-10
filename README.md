# Figarts Skeleton Plugin - Lite Version

A minimal WordPress skeleton plugin with Laravel-inspired architecture for Figarts projects. This is the **lite version** with only essential components.

## Features

- **Laravel-like Architecture**: Familiar structure for Laravel developers
- **Service Container**: Dependency injection and service management
- **Minimal Footprint**: Only essential components included
- **Easy to Extend**: Add your own services and providers

## Installation

1. Upload the plugin to your WordPress plugins directory
2. Activate the plugin through the WordPress admin
3. The plugin will automatically bootstrap and register its services

## Quick Start

### Basic Usage

```php
// Access the application
$app = \Figarts\Skeleton\Application::getInstance();

// Register a service
$app->getContainer()->singleton('my_service', function() {
    return new MyService();
});

// Use a service
$myService = $app->make('my_service');
```

### Creating a Service

```php
namespace YourNamespace\Services;

class MyService
{
    public function doSomething()
    {
        return 'Hello from MyService!';
    }
}
```

### Creating a Service Provider

```php
namespace YourNamespace\Providers;

use YourNamespace\Services\MyService;

class MyServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->getContainer()->singleton('my_service', function ($app) {
            return new MyService();
        });
    }

    public function boot()
    {
        // Bootstrap your service
    }
}
```

### Registering Service Providers

Add your service providers to `app/Application.php`:

```php
protected function registerCoreServiceProviders()
{
    $providers = [
        \YourNamespace\Providers\MyServiceProvider::class,
    ];

    foreach ($providers as $provider) {
        $this->register($provider);
    }
}
```

## Directory Structure

```
figarts-skeleton/
├── app/
│   ├── Application.php
│   ├── Container/
│   │   └── Container.php
│   ├── Facades/
│   │   ├── App.php
│   │   └── Facade.php
│   ├── Providers/
│   │   └── ServiceProvider.php
│   └── Exceptions/
│       └── Handler.php
├── config/
│   └── app.php
├── bootstrap/
│   └── autoloader.php
└── figarts-skeleton.php
```

## Configuration

Configuration files are stored in the `config/` directory:

- `app.php` - Application configuration

## Service Providers

The lite version includes no service providers by default. Add your own:

```php
// In app/Application.php
$providers = [
    \YourNamespace\Providers\MyServiceProvider::class,
];
```

## Facades

Available facades:

- `App` - Application instance

## Examples

### Simple Hook Registration

```php
// In your service provider
public function boot()
{
    add_action('wp_head', function() {
        echo '<!-- Custom head content -->';
    });
}
```

### Custom Post Type

```php
// In your service provider
public function boot()
{
    add_action('init', function() {
        register_post_type('product', [
            'labels' => ['name' => 'Products'],
            'public' => true,
            'supports' => ['title', 'editor'],
        ]);
    });
}
```

## Setup Script

Use the included setup script to customize the skeleton:

```bash
./setup.sh
```

This will prompt you for:
- Plugin name
- Plugin slug
- Namespace
- Constant prefix
- Author information

## Code Standards

This skeleton includes PHP_CodeSniffer (PHPCS) with WordPress Coding Standards for maintaining code quality.

### Installation

Install PHPCS and WordPress standards via Composer:

```bash
composer install --dev
```

### Running PHPCS

Check your code against WordPress standards:

```bash
# Using Composer scripts
composer run lint

# Or directly
./vendor/bin/phpcs

# Check specific file or directory
./vendor/bin/phpcs app/Services/MyService.php
```

### Auto-fixing Issues

Automatically fix coding standard violations:

```bash
# Using Composer scripts
composer run lint:fix

# Or directly
./vendor/bin/phpcbf
```

### Configuration

PHPCS is configured via `phpcs.xml.dist` with the following standards:

- **WordPress-Core**: WordPress core coding standards
- **WordPress-Extra**: Extra WordPress-specific rules
- **WordPress-Docs**: Documentation standards
- **PHPCompatibilityWP**: PHP 7.4+ compatibility checks

### Customizing Standards

Edit `phpcs.xml.dist` to customize rules:

```xml
<!-- Example: Exclude a specific rule -->
<rule ref="WordPress">
    <exclude name="WordPress.PHP.YodaConditions"/>
</rule>
```

### CI/CD Integration

Add to your CI/CD pipeline:

```bash
# GitHub Actions example
composer install --dev --no-interaction
composer run lint
```

## License

This plugin is proprietary software owned by Figarts.

## Support

For support and questions, contact the Figarts development team.