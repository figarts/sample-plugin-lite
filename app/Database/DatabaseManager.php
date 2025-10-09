<?php

namespace Figarts\Skeleton\Database;

use Figarts\Skeleton\Application;

/**
 * Database Manager
 * 
 * Provides Laravel-like database management
 */
class DatabaseManager
{
    /**
     * The application instance
     */
    protected $app;

    /**
     * The database connections
     */
    protected $connections = [];

    /**
     * Create a new database manager instance
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    /**
     * Get a database connection
     */
    public function connection($name = null)
    {
        $name = $name ?: $this->getDefaultConnection();

        if (!isset($this->connections[$name])) {
            $this->connections[$name] = $this->makeConnection($name);
        }

        return $this->connections[$name];
    }

    /**
     * Create a new connection
     */
    protected function makeConnection($name)
    {
        $config = $this->app->make('config')->get("database.connections.{$name}");

        if (!$config) {
            throw new \Exception("Database connection [{$name}] not configured.");
        }

        return new Connection($config);
    }

    /**
     * Get the default connection name
     */
    protected function getDefaultConnection()
    {
        return $this->app->make('config')->get('database.default', 'wordpress');
    }

    /**
     * Get a query builder instance
     */
    public function table($table)
    {
        return $this->connection()->table($table);
    }

    /**
     * Run a raw SQL query
     */
    public function query($sql, $bindings = [])
    {
        return $this->connection()->query($sql, $bindings);
    }

    /**
     * Begin a database transaction
     */
    public function beginTransaction()
    {
        return $this->connection()->beginTransaction();
    }

    /**
     * Commit a database transaction
     */
    public function commit()
    {
        return $this->connection()->commit();
    }

    /**
     * Rollback a database transaction
     */
    public function rollback()
    {
        return $this->connection()->rollback();
    }
}
