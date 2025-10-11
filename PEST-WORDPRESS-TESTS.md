# Pest WordPress Integration Tests

## 🎉 Pure Pest Syntax for Everything!

Your plugin now uses **Pest syntax for ALL tests** - including WordPress integration tests!

---

## Quick Start

### 1. Install WordPress Test Suite (One-time)

```bash
bash bin/install-wp-tests.sh wordpress_test root 'password' localhost latest
```

### 2. Run Tests

```bash
# Fast unit tests (0.2s - no WordPress)
composer test
composer test:unit

# WordPress integration tests with Pest syntax (5-10s)
composer test:wordpress

# Run everything
composer test:all
```

---

## Test Structure

```
tests/
├── Pest.php                    # Unit test bootstrap (mocked WP)
├── Pest-integration.php        # WordPress test bootstrap (real WP)
├── Unit/                       # Fast unit tests
│   ├── ApplicationTest.php
│   └── ContainerTest.php
├── Feature/                    # Fast feature tests
│   └── ExampleTest.php
└── WordPress/                  # WordPress integration (Pest syntax!)
    ├── ApplicationTest.php     ← Pure Pest!
    ├── HooksTest.php          ← Pure Pest!
    └── DatabaseTest.php       ← Pure Pest!
```

---

## What's Different?

### ❌ Old Way (PHPUnit):
```php
class MyTest extends WP_UnitTestCase {
    public function test_option() {
        update_option('test', 'value');
        $this->assertEquals('value', get_option('test'));
    }
}
```

### ✅ New Way (Pest):
```php
test('option works', function () {
    update_option('test', 'value');
    
    expect(get_option('test'))->toBe('value');
});
```

---

## Test Examples

### Application Tests
```php
test('plugin initializes with WordPress', function () {
    $app = Application::get_instance();
    
    expect($app)->toBeInstanceOf(Application::class)
        ->and($app->get_container())->not->toBeNull();
});
```

### Hook Tests
```php
test('add_action works', function () {
    $executed = false;
    
    add_action('test_action', function() use (&$executed) {
        $executed = true;
    });
    
    do_action('test_action');
    
    expect($executed)->toBeTrue();
});
```

### Database Tests
```php
test('can create post', function () {
    $post_id = create_test_post([
        'post_title' => 'Test Post',
    ]);
    
    expect($post_id)->toBeGreaterThan(0);
    
    $post = get_post($post_id);
    expect($post->post_title)->toBe('Test Post');
});
```

---

## Helper Functions

The `Pest-integration.php` provides helpful shortcuts:

```php
// Get WordPress database
$wpdb = wpdb();

// Create test post
$post_id = create_test_post([
    'post_title' => 'My Test Post',
    'post_content' => 'Content here',
]);

// Create test user
$user_id = create_test_user([
    'user_login' => 'testuser',
    'user_email' => 'test@example.com',
]);
```

---

## Test Coverage

### 23 WordPress Integration Tests (All in Pest!)

**Application Tests (5 tests)**
- ✅ Plugin initialization
- ✅ Constants defined
- ✅ Functions available
- ✅ Service binding
- ✅ Config loading

**Hook Tests (6 tests)**
- ✅ add_action
- ✅ add_filter
- ✅ Custom actions
- ✅ Priority
- ✅ Multiple parameters
- ✅ Data modification

**Database Tests (12 tests)**
- ✅ Database connection
- ✅ Query tables
- ✅ Options CRUD
- ✅ Transients
- ✅ Posts CRUD
- ✅ Users
- ✅ Post meta
- ✅ Terms/categories
- ✅ Query posts

---

## Commands Summary

```bash
# Development (fast feedback)
composer test              # Unit tests (0.2s)

# WordPress testing
composer test:wordpress    # Integration tests (5-10s)

# Run everything
composer test:all          # All tests

# With coverage
composer test:coverage     # Code coverage

# Legacy PHPUnit integration (if needed)
composer test:legacy-integration
```

---

## Writing New Tests

Create a new file in `tests/WordPress/`:

```php
<?php
/**
 * My Feature Tests
 *
 * @package Figarts_Skeleton
 */

test('my custom feature works', function () {
    // WordPress is fully loaded!
    
    $option = get_option('siteurl');
    
    expect($option)->toBeString()
        ->and($option)->not->toBeEmpty();
});

test('can use WordPress functions', function () {
    $post_id = wp_insert_post([
        'post_title' => 'Test',
        'post_status' => 'publish',
    ]);
    
    expect($post_id)->toBeGreaterThan(0);
});
```

Run it:
```bash
composer test:wordpress
```

---

## Pest Features You Can Use

### Expectations
```php
expect($value)->toBe('expected')
expect($value)->toBeTrue()
expect($value)->toBeGreaterThan(5)
expect($array)->toHaveKey('key')
expect($array)->toHaveKeys(['key1', 'key2'])
expect($object)->toBeInstanceOf(MyClass::class)
```

### Chaining
```php
expect($post)
    ->toBeInstanceOf(WP_Post::class)
    ->and($post->post_status)->toBe('publish')
    ->and($post->post_title)->toContain('Test');
```

### Higher Order Tests
```php
test('multiple assertions')
    ->expect(fn() => get_option('test'))
    ->toBe('value');
```

---

## Advantages Over PHPUnit

✅ **Cleaner syntax** - More readable  
✅ **Less boilerplate** - No class declarations  
✅ **Better error messages** - Pest shows exactly what failed  
✅ **Faster to write** - Less typing  
✅ **Modern PHP** - Uses closures and arrow functions  

---

## Setup Troubleshooting

### ❌ "Could not find wordpress-tests-lib"
```bash
bash bin/install-wp-tests.sh wordpress_test root 'password' localhost latest
```

### ❌ Database connection error
Try `127.0.0.1` instead of `localhost`:
```bash
bash bin/install-wp-tests.sh wordpress_test root 'password' 127.0.0.1 latest
```

### ❌ Permission denied
```bash
chmod +x bin/install-wp-tests.sh
```

---

## Key Differences from wp-pest Package

Our setup is **better** because:

| Feature | Our Setup | wp-pest |
|---------|-----------|---------|
| **Pest Version** | ✅ v2 (latest) | ❌ v1 (old) |
| **Database** | ✅ Real MySQL | SQLite |
| **Production-like** | ✅ Yes | No |
| **Maintenance** | ✅ Under your control | Depends on package |
| **Syntax** | ✅ Pure Pest | Mixed |

---

## Next Steps

1. ✅ **Install WordPress test suite** (if not done)
2. ✅ **Run tests**: `composer test:wordpress`
3. ✅ **Write your tests** in `tests/WordPress/`
4. ✅ **Enjoy Pest everywhere!** 🎉

---

Happy Testing with Pest! 🚀

