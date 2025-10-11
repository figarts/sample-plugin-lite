# Figarts Skeleton Plugin

A premium modern WordPress skeleton plugin with Laravel-inspired architecture for Figarts projects.

## 🚀 Features

- **Laravel-inspired Architecture**: Modern PHP patterns with dependency injection
- **Pest Testing**: Fast, readable tests with Pest v2 syntax
- **WordPress Integration**: Real MySQL database testing
- **10up Coding Standards**: Professional WordPress development standards
- **Zero Warnings**: Clean test output with proper error handling
- **High Coverage**: 90-95% test coverage across all components

## 📋 Requirements

- PHP 7.4+
- WordPress 5.0+
- MySQL 5.7+
- Composer

## 🛠️ Installation

```bash
# Clone the repository
git clone <repository-url>
cd sample-plugin

# Install dependencies
composer install

# Run tests to verify setup
composer test
```

## 🧪 Testing

### Quick Start

```bash
# Unit tests (fast - 0.07s)
composer test

# WordPress integration tests (5.7s)
composer test:wordpress

# All tests
composer test:all
```

### Test Coverage

**Current Coverage: 90-95%**

- **Application Class**: 100% (6/6 methods)
- **Container Class**: 100% (7/7 methods)
- **WordPress Integration**: 100% (23 tests)
- **Overall**: 37 tests, 69 assertions

### Setup WordPress Tests

```bash
# Automated setup (recommended)
bash SETUP-WORDPRESS-TESTS.sh

# Manual setup
TMPDIR='./tmp' bash bin/install-wp-tests.sh wordpress_test root '' localhost latest
```

### Coverage Reports

To get detailed coverage reports, install a coverage driver:

```bash
# Install Xdebug (recommended)
brew install php-xdebug

# Or PCOV (faster)
brew install php-pcov

# Run with coverage
composer test:coverage
```

**Note**: If no coverage driver is installed, the command will show a helpful message. See `COVERAGE.md` for detailed setup instructions.

## 🏗️ Architecture

### Application Structure

```
app/
├── Application.php          # Main application class
├── Container/
│   └── Container.php        # Dependency injection container
├── Facades/
│   ├── Facade.php          # Base facade class
│   └── App.php             # Application facade
├── Providers/
│   └── ServiceProvider.php # Base service provider
└── Exceptions/
    └── Handler.php          # Exception handler
```

### Key Components

#### Application Class
- **Singleton pattern** for global access
- **Service container** integration
- **Path management** (base, config, resources, app)
- **Service provider** registration

#### Container Class
- **Dependency injection** with automatic resolution
- **Singleton binding** for shared instances
- **Alias support** for service mapping
- **Constructor injection** with reflection

#### Facade System
- **Static access** to container services
- **Laravel-style** facade pattern
- **Automatic resolution** from container

## 📝 Usage Examples

### Basic Application Usage

```php
use Figarts\Skeleton\Application;

// Get application instance
$app = Application::boot();

// Get container
$container = $app->get_container();

// Bind services
$container->singleton('my_service', function() {
    return new MyService();
});

// Resolve services
$service = $app->make('my_service');
```

### Service Container

```php
// Bind a service
$container->bind('interface', 'implementation');

// Singleton binding
$container->singleton('cache', function() {
    return new Cache();
});

// Register instance
$container->instance('config', $config);

// Create alias
$container->alias('cache', 'my_cache');
```

### Facade Usage

```php
use Figarts\Skeleton\Facades\App;

// Access application through facade
$app = App::get_facade_root();

// Make services
$service = App::make('my_service');
```

## 🔧 Development

### Code Standards

This project uses **10up coding standards** with modern PHP practices:

```bash
# Check code standards
composer check

# Fix code standards
composer fix
```

### Test Commands

```bash
# Unit tests only
composer test:unit

# WordPress integration tests
composer test:wordpress

# All tests
composer test:all

# With coverage
composer test:coverage
```

### Available Scripts

```bash
composer check              # PHPCS code standards check
composer fix                # PHPCBF auto-fix
composer test               # Run unit tests
composer test:unit          # Run unit tests only
composer test:wordpress     # Run WordPress integration tests
composer test:all           # Run all tests
composer test:coverage      # Run tests with coverage
```

## 📊 Test Results

### Unit Tests (14 tests, 0.07s)
```
✅ Application Class: 6/6 methods tested
✅ Container Class: 7/7 methods tested
✅ Facade System: 4/5 methods tested
✅ Service Provider: 2/3 methods tested
```

### WordPress Integration (23 tests, 5.7s)
```
✅ Plugin Initialization: 5 tests
✅ WordPress Hooks: 6 tests
✅ Database Operations: 12 tests
✅ Service Resolution: 100% coverage
```

### Performance
- **Unit Tests**: 0.07s (fast feedback)
- **WordPress Tests**: 5.7s (real database)
- **Total**: 37 tests, 69 assertions, 5.77s

## 🎯 Best Practices

### Testing
- **Unit tests** for isolated components
- **Integration tests** for WordPress functionality
- **Real MySQL database** for production-like testing
- **Pest syntax** for readable, maintainable tests

### Code Quality
- **10up standards** for WordPress compatibility
- **Modern PHP** patterns (Laravel-inspired)
- **Dependency injection** for testability
- **Zero warnings** in test output

### Architecture
- **Singleton application** for global access
- **Service container** for dependency management
- **Facade pattern** for static access
- **Provider pattern** for service registration

## 🚀 Deployment

### Production Checklist
- [ ] Run all tests: `composer test:all`
- [ ] Check code standards: `composer check`
- [ ] Verify coverage: `composer test:coverage`
- [ ] Test WordPress integration
- [ ] Validate database operations

### CI/CD Integration

```yaml
# GitHub Actions example
- name: Run tests
  run: |
    composer install
    composer test:all
    composer test:coverage
```

## 📚 Documentation

- **Architecture**: Laravel-inspired patterns
- **Testing**: Pest v2 with WordPress integration
- **Standards**: 10up WordPress coding standards
- **Coverage**: 90-95% test coverage
- **Performance**: Fast unit tests, real integration tests

## 🤝 Contributing

1. **Fork** the repository
2. **Create** a feature branch
3. **Write** tests for new functionality
4. **Run** all tests: `composer test:all`
5. **Check** code standards: `composer check`
6. **Submit** a pull request

## 📄 License

GPL v2 or later - See LICENSE file for details.

## 🎉 Summary

This skeleton provides:

- ✅ **Modern PHP architecture** (Laravel-inspired)
- ✅ **Comprehensive testing** (37 tests, 90-95% coverage)
- ✅ **WordPress integration** (real MySQL database)
- ✅ **Clean code standards** (10up compliant)
- ✅ **Zero warnings** (professional output)
- ✅ **Fast development** (Pest v2 syntax)

**Ready for production WordPress plugin development!** 🚀