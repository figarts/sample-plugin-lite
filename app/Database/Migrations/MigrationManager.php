<?php

namespace Figarts\Skeleton\Database\Migrations;

use Figarts\Skeleton\Application;

/**
 * Migration Manager
 * 
 * Provides Laravel-like migration functionality
 */
class MigrationManager
{
    /**
     * The application instance
     */
    protected $app;

    /**
     * The migration table name
     */
    protected $table;

    /**
     * The migration path
     */
    protected $path;

    /**
     * Create a new migration manager instance
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
        $this->table = $app->make('config')->get('database.migrations.table', 'figarts_migrations');
        $this->path = $app->make('config')->get('database.migrations.path');
    }

    /**
     * Run the pending migrations
     */
    public function run()
    {
        $this->createMigrationTable();
        
        $migrations = $this->getPendingMigrations();
        
        foreach ($migrations as $migration) {
            $this->runMigration($migration);
        }
    }

    /**
     * Rollback the last batch of migrations
     */
    public function rollback()
    {
        $this->createMigrationTable();
        
        $migrations = $this->getLastBatchMigrations();
        
        foreach ($migrations as $migration) {
            $this->rollbackMigration($migration);
        }
    }

    /**
     * Create the migration table
     */
    protected function createMigrationTable()
    {
        $db = $this->app->make('db');
        
        $sql = "CREATE TABLE IF NOT EXISTS {$this->table} (
            id int(11) NOT NULL AUTO_INCREMENT,
            migration varchar(255) NOT NULL,
            batch int(11) NOT NULL,
            PRIMARY KEY (id)
        )";
        
        $db->execute($sql);
    }

    /**
     * Get pending migrations
     */
    protected function getPendingMigrations()
    {
        $db = $this->app->make('db');
        $ran = $db->query("SELECT migration FROM {$this->table}");
        $ranMigrations = array_column($ran, 'migration');
        
        $files = glob($this->path . '/*.php');
        $migrations = [];
        
        foreach ($files as $file) {
            $migration = basename($file, '.php');
            if (!in_array($migration, $ranMigrations)) {
                $migrations[] = $migration;
            }
        }
        
        sort($migrations);
        return $migrations;
    }

    /**
     * Get the last batch of migrations
     */
    protected function getLastBatchMigrations()
    {
        $db = $this->app->make('db');
        $batch = $db->queryScalar("SELECT MAX(batch) FROM {$this->table}");
        
        if (!$batch) {
            return [];
        }
        
        $migrations = $db->query("SELECT migration FROM {$this->table} WHERE batch = {$batch} ORDER BY id DESC");
        return array_column($migrations, 'migration');
    }

    /**
     * Run a migration
     */
    protected function runMigration($migration)
    {
        $file = $this->path . '/' . $migration . '.php';
        
        if (!file_exists($file)) {
            throw new \Exception("Migration file not found: {$file}");
        }
        
        require_once $file;
        
        $class = $this->getMigrationClass($migration);
        $instance = new $class();
        
        $instance->up();
        
        $this->recordMigration($migration);
    }

    /**
     * Rollback a migration
     */
    protected function rollbackMigration($migration)
    {
        $file = $this->path . '/' . $migration . '.php';
        
        if (!file_exists($file)) {
            throw new \Exception("Migration file not found: {$file}");
        }
        
        require_once $file;
        
        $class = $this->getMigrationClass($migration);
        $instance = new $class();
        
        $instance->down();
        
        $this->removeMigration($migration);
    }

    /**
     * Get the migration class name
     */
    protected function getMigrationClass($migration)
    {
        $parts = explode('_', $migration);
        $class = '';
        
        foreach ($parts as $part) {
            $class .= ucfirst($part);
        }
        
        return $class;
    }

    /**
     * Record a migration as run
     */
    protected function recordMigration($migration)
    {
        $db = $this->app->make('db');
        $batch = $db->queryScalar("SELECT MAX(batch) FROM {$this->table}") ?: 0;
        
        $db->execute(
            "INSERT INTO {$this->table} (migration, batch) VALUES (%s, %d)",
            [$migration, $batch + 1]
        );
    }

    /**
     * Remove a migration record
     */
    protected function removeMigration($migration)
    {
        $db = $this->app->make('db');
        $db->execute("DELETE FROM {$this->table} WHERE migration = %s", [$migration]);
    }
}
