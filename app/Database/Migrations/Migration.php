<?php

namespace Figarts\Skeleton\Database\Migrations;

use Figarts\Skeleton\Application;

/**
 * Base Migration Class
 * 
 * All migrations should extend this class
 */
abstract class Migration
{
    /**
     * The application instance
     */
    protected $app;

    /**
     * The database connection
     */
    protected $db;

    /**
     * Create a new migration instance
     */
    public function __construct()
    {
        $this->app = Application::getInstance();
        $this->db = $this->app->make('db');
    }

    /**
     * Run the migrations
     */
    abstract public function up();

    /**
     * Reverse the migrations
     */
    abstract public function down();

    /**
     * Create a new table
     */
    protected function createTable($table, $callback)
    {
        $schema = new Schema($table);
        $callback($schema);
        $this->db->execute($schema->toSql());
    }

    /**
     * Drop a table
     */
    protected function dropTable($table)
    {
        $this->db->execute("DROP TABLE IF EXISTS {$table}");
    }

    /**
     * Add a column to a table
     */
    protected function addColumn($table, $column, $type)
    {
        $this->db->execute("ALTER TABLE {$table} ADD COLUMN {$column} {$type}");
    }

    /**
     * Drop a column from a table
     */
    protected function dropColumn($table, $column)
    {
        $this->db->execute("ALTER TABLE {$table} DROP COLUMN {$column}");
    }

    /**
     * Rename a table
     */
    protected function renameTable($from, $to)
    {
        $this->db->execute("RENAME TABLE {$from} TO {$to}");
    }

    /**
     * Rename a column
     */
    protected function renameColumn($table, $from, $to)
    {
        $this->db->execute("ALTER TABLE {$table} CHANGE {$from} {$to}");
    }
}
