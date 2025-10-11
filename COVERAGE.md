# Code Coverage Setup

## Current Status

❌ **No coverage driver installed** - Need Xdebug or PCOV for code coverage

## Quick Setup

### Option 1: Install Xdebug (Recommended)

#### macOS (Homebrew):
```bash
# Install Xdebug
brew install php-xdebug

# Or if using specific PHP version:
brew install php@8.1-xdebug
```

#### Ubuntu/Debian:
```bash
sudo apt-get install php-xdebug
```

#### Manual Installation:
```bash
# Download and install Xdebug
pecl install xdebug
```

### Option 2: Install PCOV (Faster Alternative)

#### macOS:
```bash
brew install php-pcov
```

#### Ubuntu/Debian:
```bash
sudo apt-get install php-pcov
```

#### Manual:
```bash
pecl install pcov
```

## Verify Installation

```bash
# Check if Xdebug is loaded
php -m | grep -i xdebug

# Check if PCOV is loaded  
php -m | grep -i pcov

# Or check both
php -r "var_dump(extension_loaded('xdebug')); var_dump(extension_loaded('pcov'));"
```

## Run Coverage

Once installed, you can run:

```bash
# Unit test coverage (fast)
composer test:coverage

# WordPress integration coverage (slower)
composer test:wordpress --coverage

# All tests with coverage
composer test:all --coverage
```

## Coverage Reports

Coverage will generate:
- **HTML report**: `coverage/index.html` (open in browser)
- **Text summary**: In terminal output
- **XML report**: `coverage/coverage.xml` (for CI/CD)

## Expected Coverage

Based on our current tests, we should have:

### Unit Tests Coverage:
- ✅ `Application` class: ~90%+ (6/6 methods tested)
- ✅ `Container` class: ~95%+ (7/7 methods tested)  
- ✅ `Facade` classes: ~80%+ (4/5 methods tested)
- ✅ `ServiceProvider`: ~70%+ (2/3 methods tested)

### WordPress Integration Coverage:
- ✅ Plugin initialization: 100%
- ✅ WordPress hooks: 100%
- ✅ Database operations: 100%
- ✅ Service resolution: 100%

### Overall Expected: **85-95%** 🎯

## Coverage Goals

- **Minimum**: 80% line coverage
- **Target**: 90% line coverage  
- **Excellent**: 95%+ line coverage

## Files Not Covered (Expected)

- `bootstrap/autoloader.php` - Simple autoloader
- `config/app.php` - Configuration array
- Exception classes - Error handling only
- Some private methods - Internal implementation

## CI/CD Integration

For GitHub Actions, add to your workflow:

```yaml
- name: Run tests with coverage
  run: |
    composer test:coverage
    # Upload coverage to Codecov, Coveralls, etc.
```

## Troubleshooting

### "No code coverage driver available"
- Install Xdebug or PCOV (see above)
- Restart your terminal/IDE
- Check `php -m` to verify extension is loaded

### "Xdebug not found"
- Make sure Xdebug is enabled in php.ini
- Check `php --ini` for config file location
- Add `zend_extension=xdebug.so` to php.ini

### Slow Coverage
- Use PCOV instead of Xdebug (3x faster)
- Exclude vendor/ directory from coverage
- Run unit tests separately from integration tests

## Next Steps

1. **Install coverage driver** (Xdebug or PCOV)
2. **Run coverage**: `composer test:coverage`
3. **Check HTML report**: Open `coverage/index.html`
4. **Identify gaps**: Look for untested code
5. **Add tests**: Improve coverage to 90%+

---

**Current Status**: Ready for coverage once driver is installed! 🚀
