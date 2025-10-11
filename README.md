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
$app = \Figarts\Skeleton\Application::get_instance();

// Register a service
$app->get_container()->singleton('my_service', function() {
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
        $this->app->get_container()->singleton('my_service', function ($app) {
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
protected function register_core_service_providers()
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

## Testing

This skeleton includes [wp-pest](https://github.com/dingo-d/wp-pest) for WordPress integration and unit testing with Pest PHP.

### Installation

Install testing dependencies via Composer:

```bash
composer install --dev
```

### Setting Up Tests

First, install wp-pest as a setup tool:

```bash
# Install wp-pest temporarily for setup
composer require --dev dingo-d/wp-pest --ignore-platform-reqs

# Run setup for plugin
vendor/bin/wp-pest setup plugin --plugin-slug=figarts-skeleton

# Or for theme development
vendor/bin/wp-pest setup theme

# With specific WordPress version
vendor/bin/wp-pest setup plugin --plugin-slug=figarts-skeleton --wp-version=6.4

# For CI environments (skip deletion prompts)
vendor/bin/wp-pest setup plugin --plugin-slug=figarts-skeleton --skip-delete

# After setup, you can optionally remove wp-pest (tests will still work)
composer remove --dev dingo-d/wp-pest
```

This will:
- Create `tests/` directory with example tests
- Download WordPress test suite to `wp/` directory
- Set up PHPUnit configuration
- Configure Pest PHP for WordPress

### Running Tests

```bash
# Run all tests
composer run test

# Run only unit tests
composer run test:unit

# Run only integration tests
composer run test:integration

# Run with coverage report
composer run test:coverage

# Or use Pest directly
./vendor/bin/pest
./vendor/bin/pest --group=unit
./vendor/bin/pest --group=integration
```

### Writing Tests

#### Unit Tests

Create unit tests in `tests/Unit/`:

```php
<?php

// tests/Unit/MyServiceTest.php

test('my service does something', function () {
    $service = new MyService();
    
    expect($service->doSomething())
        ->toBe('expected result');
});
```

#### Integration Tests

Create integration tests in `tests/Integration/`:

```php
<?php

use Yoast\WPTestUtils\WPIntegration\TestCase;

// Important: Skip this file when running unit tests
if (isUnitTest()) {
    return;
}

uses(TestCase::class);

test('WordPress REST API works', function () {
    $request = new WP_REST_Request('GET', '/wp/v2/posts');
    $response = rest_do_request($request);
    
    expect($response->get_status())->toBe(200);
});

test('creating a post works', function () {
    $post_id = wp_insert_post([
        'post_title' => 'Test Post',
        'post_content' => 'Test content',
        'post_status' => 'publish',
    ]);
    
    expect($post_id)->toBeGreaterThan(0);
    expect(get_post($post_id)->post_title)->toBe('Test Post');
});
```

### Test Helper

Add this helper to `tests/Pest.php` or `tests/Helpers.php`:

```php
<?php

/**
 * Check if running unit tests
 * 
 * This is needed due to how Pest handles file loading
 */
function isUnitTest(): bool {
    return !empty($GLOBALS['argv']) && $GLOBALS['argv'][1] === '--group=unit';
}
```

### Test Structure

```
tests/
├── Integration/        # WordPress integration tests
│   └── ExampleTest.php
├── Unit/              # Pure unit tests
│   └── ExampleTest.php
├── Pest.php           # Pest configuration
└── bootstrap.php      # Test bootstrap
```

### CI/CD Testing

Add to your CI/CD pipeline:

```yaml
# GitHub Actions example
- name: Install dependencies
  run: composer install --no-interaction

- name: Install wp-pest setup tool
  run: composer require --dev dingo-d/wp-pest --ignore-platform-reqs --no-interaction

- name: Setup tests
  run: vendor/bin/wp-pest setup plugin --plugin-slug=figarts-skeleton --skip-delete

- name: Run tests
  run: composer run test
```

### Features

- ✅ **Pest PHP** - Modern, elegant testing syntax
- ✅ **WordPress Integration** - Full WordPress test environment
- ✅ **In-Memory Database** - Fast SQLite-based tests
- ✅ **Unit & Integration** - Separate test suites
- ✅ **Easy Setup** - One command to get started
- ✅ **CI/CD Ready** - Works in automated pipelines

## License

This plugin is proprietary software owned by Figarts.

## Support

For support and questions, contact the Figarts development team.