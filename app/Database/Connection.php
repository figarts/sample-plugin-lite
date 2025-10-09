<?php

namespace Figarts\Skeleton\Database;

use Figarts\Skeleton\Database\Query\Builder;

/**
 * Database Connection
 * 
 * Provides a Laravel-like database connection
 */
class Connection
{
    /**
     * The connection configuration
     */
    protected $config;

    /**
     * The WordPress database instance
     */
    protected $wpdb;

    /**
     * Create a new connection instance
     */
    public function __construct(array $config)
    {
        $this->config = $config;
        global $wpdb;
        $this->wpdb = $wpdb;
    }

    /**
     * Get a query builder for the given table
     */
    public function table($table)
    {
        return new Builder($this, $table);
    }

    /**
     * Run a raw SQL query
     */
    public function query($sql, $bindings = [])
    {
        if (!empty($bindings)) {
            $sql = $this->wpdb->prepare($sql, $bindings);
        }

        return $this->wpdb->get_results($sql);
    }

    /**
     * Run a raw SQL query and return the first result
     */
    public function queryOne($sql, $bindings = [])
    {
        if (!empty($bindings)) {
            $sql = $this->wpdb->prepare($sql, $bindings);
        }

        return $this->wpdb->get_row($sql);
    }

    /**
     * Run a raw SQL query and return a single value
     */
    public function queryScalar($sql, $bindings = [])
    {
        if (!empty($bindings)) {
            $sql = $this->wpdb->prepare($sql, $bindings);
        }

        return $this->wpdb->get_var($sql);
    }

    /**
     * Execute a raw SQL query
     */
    public function execute($sql, $bindings = [])
    {
        if (!empty($bindings)) {
            $sql = $this->wpdb->prepare($sql, $bindings);
        }

        return $this->wpdb->query($sql);
    }

    /**
     * Begin a database transaction
     */
    public function beginTransaction()
    {
        return $this->wpdb->query('START TRANSACTION');
    }

    /**
     * Commit a database transaction
     */
    public function commit()
    {
        return $this->wpdb->query('COMMIT');
    }

    /**
     * Rollback a database transaction
     */
    public function rollback()
    {
        return $this->wpdb->query('ROLLBACK');
    }

    /**
     * Get the last insert ID
     */
    public function lastInsertId()
    {
        return $this->wpdb->insert_id;
    }

    /**
     * Get the number of affected rows
     */
    public function affectedRows()
    {
        return $this->wpdb->rows_affected;
    }

    /**
     * Get the last error
     */
    public function lastError()
    {
        return $this->wpdb->last_error;
    }

    /**
     * Get the WordPress database instance
     */
    public function getWpdb()
    {
        return $this->wpdb;
    }
}
