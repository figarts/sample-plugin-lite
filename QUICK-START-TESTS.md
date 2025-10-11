# Quick Start: WordPress Integration Tests

## TL;DR - Get Testing in 2 Minutes

### 1. Install WordPress Test Suite

```bash
# Replace 'password' with your MySQL root password
bash bin/install-wp-tests.sh wordpress_test root 'password' localhost latest
```

### 2. Run Unit Tests (Fast - No Setup Needed)

```bash
composer test
```
**Output:** ✅ 14 tests passing in ~0.2s

### 3. Run Integration Tests (Real WordPress)

```bash
composer test:integration
```
**Output:** ✅ 14 integration tests with real WordPress

---

## What's The Difference?

| Test Type | Speed | WordPress | Database | Use Case |
|-----------|-------|-----------|----------|----------|
| **Unit** | ⚡ 0.2s | ❌ Mocked | ❌ No | Development (TDD) |
| **Integration** | 🐌 5-10s | ✅ Real | ✅ Test DB | Before commit |

---

## Test Commands

```bash
# Fast unit tests (use during development)
composer test
composer test:unit

# Integration tests (real WordPress)
composer test:integration

# Run everything
composer test:all

# With coverage
composer test:coverage
```

---

## Common Setup Issues

### ❌ "Could not find wordpress-tests-lib"
```bash
# Run the installer first!
bash bin/install-wp-tests.sh wordpress_test root 'password' localhost latest
```

### ❌ "Connection refused" / Database error
```bash
# Check MySQL is running
mysql -u root -p

# Try 127.0.0.1 instead of localhost
bash bin/install-wp-tests.sh wordpress_test root 'password' 127.0.0.1 latest
```

### ❌ Permission denied: bin/install-wp-tests.sh
```bash
chmod +x bin/install-wp-tests.sh
```

---

## What Tests Are Available?

### Unit Tests (tests/Unit/)
- ✅ Application instantiation
- ✅ Container dependency injection  
- ✅ Service binding & singletons
- ✅ Path helpers

### Integration Tests (tests/Integration/)
- ✅ WordPress database operations
- ✅ Hooks & filters (add_action, add_filter)
- ✅ Options & transients API
- ✅ Post & user creation
- ✅ Plugin initialization with WP

---

## Quick Example: Write Your First Integration Test

Create `tests/Integration/MyFeatureTest.php`:

```php
<?php

class MyFeatureTest extends WP_UnitTestCase {
    
    public function test_my_custom_option() {
        // WordPress is fully loaded!
        update_option('my_plugin_setting', 'test_value');
        
        $value = get_option('my_plugin_setting');
        
        $this->assertEquals('test_value', $value);
    }
    
    public function test_custom_hook() {
        $fired = false;
        
        add_action('my_custom_hook', function() use (&$fired) {
            $fired = true;
        });
        
        do_action('my_custom_hook');
        
        $this->assertTrue($fired);
    }
}
```

Run it:
```bash
composer test:integration
```

---

## Pro Tips

1. **Use unit tests during development** (fast feedback)
2. **Run integration tests before committing** (catch WP issues)
3. **⚠️ Test database is wiped on each run** (don't use production DB!)
4. **Use factories** for test data:
   ```php
   $post_id = $this->factory()->post->create();
   $user_id = $this->factory()->user->create();
   ```

---

## Need More Help?

📖 Read the full guide: **INTEGRATION-TESTS.md**

🐛 Having issues? Check:
1. Is MySQL running?
2. Are credentials correct?
3. Did you run the installer?

Happy Testing! 🎉

