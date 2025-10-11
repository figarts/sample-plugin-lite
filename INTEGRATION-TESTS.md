# WordPress Integration Tests Setup

This guide will help you set up WordPress integration tests for this plugin.

## Overview

This plugin supports two types of tests:

1. **Unit Tests** (Fast, ~0.2s) - Test code logic in isolation with mocked WordPress
2. **Integration Tests** (Slower, ~5-30s) - Test with real WordPress loaded

## Prerequisites

- MySQL/MariaDB server running
- bash shell
- svn (Subversion)

## Installation

### Step 1: Install WordPress Test Suite

Run the installation script with your database credentials:

```bash
bash bin/install-wp-tests.sh wordpress_test root 'password' localhost latest
```

**Parameters:**
- `wordpress_test` - Test database name (will be created/recreated)
- `root` - Database user
- `password` - Database password
- `localhost` - Database host
- `latest` - WordPress version (or specific version like `6.4.2`)

**⚠️ Warning:** The test database will be **completely wiped** on each test run!

### Step 2: Verify Installation

Check that the test suite was installed:

```bash
ls -la /tmp/wordpress-tests-lib/
ls -la /tmp/wordpress/
```

You should see WordPress test files in both directories.

## Running Tests

### Run All Unit Tests (Fast)
```bash
composer test
# or
composer test:unit
```

### Run Integration Tests (With WordPress)
```bash
composer test:integration
```

### Run All Tests
```bash
composer test:all
```

### Run with Coverage
```bash
composer test:coverage
```

## Test Structure

```
tests/
├── Pest.php                          # Unit test bootstrap (mocked WP)
├── bootstrap-integration.php         # Integration test bootstrap (real WP)
├── Unit/                            # Fast unit tests (no WP)
│   ├── ApplicationTest.php
│   └── ContainerTest.php
├── Feature/                         # Fast feature tests (mocked WP)
│   └── ExampleTest.php
└── Integration/                     # Slow integration tests (real WP)
    ├── ApplicationIntegrationTest.php
    ├── WordPressHooksTest.php
    └── DatabaseTest.php
```

## What Integration Tests Cover

✅ **Real WordPress Functions**
- Database operations (CRUD)
- Options API (get_option, update_option)
- Transients API
- Post/User creation

✅ **WordPress Hooks**
- add_action / do_action
- add_filter / apply_filters
- Hook priorities

✅ **Plugin Integration**
- Plugin initialization with WordPress
- Service container with WP functions
- Configuration loading

## Writing Integration Tests

Integration tests extend `WP_UnitTestCase`:

```php
class MyIntegrationTest extends WP_UnitTestCase {
    
    public function test_wordpress_function() {
        // WordPress is fully loaded here
        $option = get_option('siteurl');
        $this->assertNotEmpty($option);
    }
    
    public function test_create_post() {
        $post_id = $this->factory()->post->create([
            'post_title' => 'Test',
        ]);
        
        $this->assertGreaterThan(0, $post_id);
    }
}
```

### Available Test Factories

```php
$this->factory()->post->create();
$this->factory()->user->create();
$this->factory()->comment->create();
$this->factory()->term->create();
$this->factory()->category->create();
$this->factory()->tag->create();
```

## Common Issues

### "Could not find wordpress-tests-lib"

**Solution:** Run the installation script:
```bash
bash bin/install-wp-tests.sh wordpress_test root 'password' localhost latest
```

### "Connection refused" / Database errors

**Solutions:**
1. Check MySQL is running: `mysql -u root -p`
2. Verify credentials in the install script
3. Check database host (might be `127.0.0.1` instead of `localhost`)

### Tests are slow

**Solution:** This is expected for integration tests. They:
- Load full WordPress (~3-5s)
- Create/destroy test database
- Run database operations

Keep unit tests (composer test) fast for development.
Run integration tests before commits/deployment.

## CI/CD Integration

### GitHub Actions Example

```yaml
name: Tests

on: [push, pull_request]

jobs:
  integration-tests:
    runs-on: ubuntu-latest
    
    services:
      mysql:
        image: mysql:5.7
        env:
          MYSQL_ROOT_PASSWORD: password
          MYSQL_DATABASE: wordpress_test
        ports:
          - 3306:3306
    
    steps:
      - uses: actions/checkout@v3
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.1'
      
      - name: Install dependencies
        run: composer install
      
      - name: Install WP Tests
        run: bash bin/install-wp-tests.sh wordpress_test root password 127.0.0.1 latest
      
      - name: Run tests
        run: composer test:all
```

## Environment Variables

Set these to customize test environment:

```bash
export WP_TESTS_DIR=/tmp/wordpress-tests-lib
export WP_CORE_DIR=/tmp/wordpress
```

## Best Practices

1. **Keep unit tests fast** - Use for TDD and rapid feedback
2. **Use integration tests for WordPress features** - Hooks, database, etc.
3. **Run integration tests before commits**
4. **Don't test WordPress core** - Test YOUR plugin code
5. **Clean up after tests** - Use tearDown() or WP_UnitTestCase auto-cleanup

## Additional Resources

- [WordPress PHPUnit Handbook](https://make.wordpress.org/core/handbook/testing/automated-testing/phpunit/)
- [WP_UnitTestCase Reference](https://developer.wordpress.org/reference/classes/wp_unittestcase/)
- [Writing Plugin Tests](https://pippinsplugins.com/unit-tests-wordpress-plugins-introduction/)

## Support

For issues with test setup:
1. Check MySQL is running
2. Verify database credentials
3. Try with different WordPress version
4. Check file permissions in /tmp/

Happy Testing! 🚀

