# Testing Guide

Complete guide for testing with wp-pest in the Figarts Skeleton Plugin.

## Table of Contents

- [Overview](#overview)
- [Quick Start](#quick-start)
- [Installation](#installation)
- [Setup](#setup)
- [Writing Tests](#writing-tests)
- [Running Tests](#running-tests)
- [Best Practices](#best-practices)
- [Troubleshooting](#troubleshooting)
- [CI/CD Integration](#cicd-integration)

## Overview

This skeleton uses [wp-pest](https://github.com/dingo-d/wp-pest) for testing, which provides:

- **Pest PHP** - Modern, elegant testing framework
- **WordPress Integration** - Full WordPress test environment
- **In-Memory Database** - Fast SQLite-based tests
- **Yoast Test Utils** - Robust WordPress test utilities

## Quick Start

```bash
# Install dependencies
composer install

# Install wp-pest setup tool
composer require --dev dingo-d/wp-pest --ignore-platform-reqs

# Set up test environment (plugin)
vendor/bin/wp-pest setup plugin --plugin-slug=figarts-skeleton

# (Optional) Remove wp-pest after setup
composer remove --dev dingo-d/wp-pest

# Run tests
composer run test

# Run specific test suites
composer run test:unit
composer run test:integration
```

## Installation

### 1. Install via Composer

```bash
composer install --dev
```

This installs:
- `dingo-d/wp-pest` - WordPress Pest integration
- `pestphp/pest` - Pest PHP framework
- `yoast/wp-test-utils` - WordPress test utilities

### 2. Install wp-pest Setup Tool

```bash
# Install wp-pest temporarily for setup
composer require --dev dingo-d/wp-pest --ignore-platform-reqs
```

Note: We use `--ignore-platform-reqs` because wp-pest has some dependency constraints that we can safely ignore for the setup process.

### 3. Setup Test Environment

For a **plugin**:

```bash
vendor/bin/wp-pest setup plugin --plugin-slug=figarts-skeleton
```

For a **theme**:

```bash
vendor/bin/wp-pest setup theme
```

### Options

```bash
# Specify WordPress version
vendor/bin/wp-pest setup plugin \
  --plugin-slug=figarts-skeleton \
  --wp-version=6.4

# Skip deletion prompts (for CI)
vendor/bin/wp-pest setup plugin \
  --plugin-slug=figarts-skeleton \
  --skip-delete
```

### 4. (Optional) Remove wp-pest

After setup is complete, you can optionally remove wp-pest as it's only needed for initial setup:

```bash
composer remove --dev dingo-d/wp-pest
```

Your tests will continue to work with just Pest PHP.

## Setup

The setup command creates:

```
your-plugin/
├── wp/                     # WordPress test suite
├── tests/
│   ├── Integration/        # Integration tests
│   │   └── ExampleTest.php
│   ├── Unit/              # Unit tests
│   │   └── ExampleTest.php
│   ├── Pest.php           # Pest configuration
│   └── bootstrap.php      # Bootstrap file
└── phpunit.xml            # PHPUnit configuration
```

### Manual Configuration

If you need to manually configure, create `tests/Helpers.php`:

```php
<?php

/**
 * Check if running unit tests
 */
function isUnitTest(): bool {
    return !empty($GLOBALS['argv']) && $GLOBALS['argv'][1] === '--group=unit';
}
```

## Writing Tests

### Unit Tests

Unit tests are fast, isolated tests that don't require WordPress.

**Location:** `tests/Unit/`

**Example:** `tests/Unit/ContainerTest.php`

```php
<?php

use Figarts\Skeleton\Container\Container;

test('container can bind and resolve', function () {
    $container = new Container();
    
    $container->bind('test', function () {
        return 'test value';
    });
    
    expect($container->make('test'))->toBe('test value');
});

test('container singleton returns same instance', function () {
    $container = new Container();
    
    $container->singleton('counter', function () {
        return new class {
            public $count = 0;
        };
    });
    
    $instance1 = $container->make('counter');
    $instance1->count++;
    
    $instance2 = $container->make('counter');
    
    expect($instance2->count)->toBe(1);
});
```

### Integration Tests

Integration tests run against a full WordPress environment.

**Location:** `tests/Integration/`

**Important:** Add this guard at the top of each integration test:

```php
<?php

use Yoast\WPTestUtils\WPIntegration\TestCase;

// Skip when running unit tests
if (isUnitTest()) {
    return;
}

uses(TestCase::class);

// Your tests here...
```

**Example:** `tests/Integration/WordPressTest.php`

```php
<?php

use Yoast\WPTestUtils\WPIntegration\TestCase;

if (isUnitTest()) {
    return;
}

uses(TestCase::class);

test('WordPress is loaded', function () {
    expect(function_exists('wp_insert_post'))->toBeTrue();
});

test('can create a post', function () {
    $post_id = wp_insert_post([
        'post_title' => 'Test Post',
        'post_content' => 'Test content',
        'post_status' => 'publish',
    ]);
    
    expect($post_id)->toBeGreaterThan(0);
    expect(get_post($post_id)->post_title)->toBe('Test Post');
});

test('REST API is available', function () {
    $request = new WP_REST_Request('GET', '/wp/v2/posts');
    $response = rest_do_request($request);
    
    expect($response->get_status())->toBe(200);
});

test('can register custom post type', function () {
    register_post_type('product', [
        'public' => true,
        'label' => 'Products',
    ]);
    
    expect(post_type_exists('product'))->toBeTrue();
});

test('can create and retrieve term', function () {
    $term = wp_insert_term('Test Category', 'category');
    
    expect($term)->not->toBeWPError();
    expect(term_exists($term['term_id']))->not->toBeNull();
});
```

### Service Tests

Test your custom services:

**Example:** `tests/Integration/ServiceTest.php`

```php
<?php

use Yoast\WPTestUtils\WPIntegration\TestCase;
use Figarts\Skeleton\Application;

if (isUnitTest()) {
    return;
}

uses(TestCase::class);

test('application boots successfully', function () {
    $app = Application::boot();
    
    expect($app)->toBeInstanceOf(Application::class);
});

test('service provider registers services', function () {
    $app = Application::get_instance();
    
    // Test your registered services
    expect($app->has('your_service'))->toBeTrue();
});
```

## Running Tests

### Using Composer Scripts

```bash
# Run all tests
composer run test

# Run only unit tests
composer run test:unit

# Run only integration tests  
composer run test:integration

# Run with coverage
composer run test:coverage
```

### Using Pest Directly

```bash
# All tests
./vendor/bin/pest

# Specific suite
./vendor/bin/pest --group=unit
./vendor/bin/pest --group=integration

# Specific file
./vendor/bin/pest tests/Unit/ContainerTest.php

# With coverage
./vendor/bin/pest --coverage

# With detailed output
./vendor/bin/pest --verbose

# Stop on first failure
./vendor/bin/pest --stop-on-failure

# Filter by test name
./vendor/bin/pest --filter="container can bind"
```

### Watch Mode

```bash
# Re-run tests on file changes
./vendor/bin/pest --watch
```

## Best Practices

### 1. Organize Tests by Type

```
tests/
├── Unit/           # Fast, isolated tests
├── Integration/    # WordPress-dependent tests
└── Feature/        # Full feature tests (optional)
```

### 2. Use Descriptive Test Names

```php
// Good ✅
test('user can create post when authenticated', function () {
    // ...
});

// Bad ❌
test('test_post', function () {
    // ...
});
```

### 3. Group Related Tests

```php
describe('Post Management', function () {
    test('can create post', function () {
        // ...
    });
    
    test('can update post', function () {
        // ...
    });
    
    test('can delete post', function () {
        // ...
    });
});
```

### 4. Use Setup and Teardown

```php
beforeEach(function () {
    // Setup before each test
    $this->user = wp_create_user('testuser', 'password', 'test@example.com');
});

afterEach(function () {
    // Cleanup after each test
    wp_delete_user($this->user);
});
```

### 5. Use Data Providers for Multiple Cases

```php
test('validates email addresses', function ($email, $expected) {
    $isValid = is_email($email);
    expect($isValid)->toBe($expected);
})->with([
    ['test@example.com', 'test@example.com'],
    ['invalid', false],
    ['@example.com', false],
]);
```

### 6. Test Edge Cases

```php
test('handles empty input gracefully', function () {
    $result = my_function('');
    expect($result)->not->toThrow();
});

test('handles null input', function () {
    $result = my_function(null);
    expect($result)->not->toThrow();
});
```

## Troubleshooting

### Issue: "WordPress not found"

**Solution:** Run the setup command first:

```bash
vendor/bin/wp-pest setup plugin --plugin-slug=figarts-skeleton
```

### Issue: Tests are slow

**Solution:** 
1. Ensure you're using in-memory database (SQLite)
2. Run only unit tests: `composer run test:unit`
3. Use `--parallel` flag: `./vendor/bin/pest --parallel`

### Issue: "Class not found" errors

**Solution:** Regenerate autoloader:

```bash
composer dump-autoload
```

### Issue: Tests failing in CI

**Solution:** Use `--skip-delete` flag:

```bash
vendor/bin/wp-pest setup plugin \
  --plugin-slug=figarts-skeleton \
  --skip-delete
```

### Issue: Integration tests running during unit tests

**Solution:** Ensure you have the `isUnitTest()` guard:

```php
if (isUnitTest()) {
    return;
}
```

## CI/CD Integration

### GitHub Actions

Create `.github/workflows/tests.yml`:

```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    strategy:
      matrix:
        php: ['7.4', '8.0', '8.1', '8.2']
    
    steps:
      - uses: actions/checkout@v3
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: ${{ matrix.php }}
          coverage: xdebug
      
      - name: Install dependencies
        run: composer install --dev --no-interaction --prefer-dist
      
      - name: Setup tests
        run: vendor/bin/wp-pest setup plugin --plugin-slug=figarts-skeleton --skip-delete
      
      - name: Run unit tests
        run: composer run test:unit
      
      - name: Run integration tests
        run: composer run test:integration
      
      - name: Generate coverage
        run: composer run test:coverage
```

### GitLab CI

Create `.gitlab-ci.yml`:

```yaml
test:
  image: php:8.1
  
  before_script:
    - apt-get update && apt-get install -y git unzip
    - curl -sS https://getcomposer.org/installer | php
    - php composer.phar install --dev --no-interaction
  
  script:
    - vendor/bin/wp-pest setup plugin --plugin-slug=figarts-skeleton --skip-delete
    - composer run test
```

## Resources

- [Pest PHP Documentation](https://pestphp.com/)
- [wp-pest GitHub](https://github.com/dingo-d/wp-pest)
- [Yoast WP Test Utils](https://github.com/Yoast/wp-test-utils)
- [WordPress Testing Handbook](https://make.wordpress.org/core/handbook/testing/)

## Support

For issues with:
- **wp-pest**: https://github.com/dingo-d/wp-pest/issues
- **Pest PHP**: https://pestphp.com/docs
- **This skeleton**: Contact Figarts development team

