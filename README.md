# Figarts Skeleton Plugin

A premium modern WordPress skeleton plugin with Laravel-inspired architecture for Figarts projects.

## Features

- **Laravel-like Architecture**: Familiar structure for Laravel developers
- **Service Container**: Dependency injection and service management
- **Routing System**: RESTful routing with parameter support
- **Database Layer**: Query builder and Eloquent-like models
- **Migration System**: Database schema management
- **Middleware Support**: Request/response middleware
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
use Figarts\Skeleton\Facades\Route;
use Figarts\Skeleton\Facades\DB;

// Define routes
Route::get('/api/users', function($request) {
    $users = DB::table('users')->get();
    return \Figarts\Skeleton\Http\Response::json($users);
});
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

### Migrations

```php
use Figarts\Skeleton\Database\Migrations\Migration;
use Figarts\Skeleton\Database\Migrations\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->createTable('users', function (Schema $schema) {
            $schema->id()
                   ->string('name')
                   ->string('email')->unique()
                   ->timestamps();
        });
    }
    
    public function down()
    {
        $this->dropTable('users');
    }
}
```

### Controllers

```php
namespace YourNamespace\Http\Controllers;

use Figarts\Skeleton\Http\Controllers\Controller;
use Figarts\Skeleton\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::all();
        return $this->json(['users' => $users]);
    }
}
```

## Directory Structure

```
figarts-skeleton/
├── app/
│   ├── Application.php
│   ├── Container/
│   ├── Database/
│   ├── Facades/
│   ├── Http/
│   ├── Models/
│   ├── Providers/
│   └── Routing/
├── config/
├── database/
│   └── migrations/
├── routes/
│   └── web.php
└── figarts-skeleton.php
```

## Configuration

Configuration files are stored in the `config/` directory:

- `app.php` - Application configuration
- `database.php` - Database configuration

## Service Providers

The plugin includes several service providers:

- `ConfigServiceProvider` - Configuration management
- `RouteServiceProvider` - Route registration
- `DatabaseServiceProvider` - Database services
- `MiddlewareServiceProvider` - Middleware management

## Facades

Available facades:

- `App` - Application instance
- `Config` - Configuration access
- `Route` - Route registration
- `DB` - Database access

## Middleware

Create middleware by extending the base `Middleware` class:

```php
use Figarts\Skeleton\Http\Middleware\Middleware;

class AuthMiddleware extends Middleware
{
    public function handle(Request $request, $next)
    {
        if (!is_user_logged_in()) {
            return new Response('Unauthorized', 401);
        }
        
        return $this->next($request, $next);
    }
}
```

## License

This plugin is proprietary software owned by Figarts.

## Support

For support and questions, contact the Figarts development team.
