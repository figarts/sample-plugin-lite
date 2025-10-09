<?php

namespace Figarts\Skeleton\Database\Migrations;

/**
 * Schema Builder
 * 
 * Provides Laravel-like schema building functionality
 */
class Schema
{
    /**
     * The table name
     */
    protected $table;

    /**
     * The table columns
     */
    protected $columns = [];

    /**
     * The table indexes
     */
    protected $indexes = [];

    /**
     * The table foreign keys
     */
    protected $foreignKeys = [];

    /**
     * Create a new schema builder instance
     */
    public function __construct($table)
    {
        $this->table = $table;
    }

    /**
     * Add an auto-incrementing primary key
     */
    public function id($name = 'id')
    {
        $this->columns[] = "{$name} int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY";
        return $this;
    }

    /**
     * Add a string column
     */
    public function string($name, $length = 255)
    {
        $this->columns[] = "{$name} varchar({$length})";
        return $this;
    }

    /**
     * Add a text column
     */
    public function text($name)
    {
        $this->columns[] = "{$name} text";
        return $this;
    }

    /**
     * Add a long text column
     */
    public function longText($name)
    {
        $this->columns[] = "{$name} longtext";
        return $this;
    }

    /**
     * Add an integer column
     */
    public function integer($name, $length = 11)
    {
        $this->columns[] = "{$name} int({$length})";
        return $this;
    }

    /**
     * Add a big integer column
     */
    public function bigInteger($name)
    {
        $this->columns[] = "{$name} bigint(20)";
        return $this;
    }

    /**
     * Add a boolean column
     */
    public function boolean($name)
    {
        $this->columns[] = "{$name} tinyint(1)";
        return $this;
    }

    /**
     * Add a decimal column
     */
    public function decimal($name, $precision = 8, $scale = 2)
    {
        $this->columns[] = "{$name} decimal({$precision},{$scale})";
        return $this;
    }

    /**
     * Add a float column
     */
    public function float($name, $precision = 8, $scale = 2)
    {
        $this->columns[] = "{$name} float({$precision},{$scale})";
        return $this;
    }

    /**
     * Add a date column
     */
    public function date($name)
    {
        $this->columns[] = "{$name} date";
        return $this;
    }

    /**
     * Add a datetime column
     */
    public function dateTime($name)
    {
        $this->columns[] = "{$name} datetime";
        return $this;
    }

    /**
     * Add a timestamp column
     */
    public function timestamp($name)
    {
        $this->columns[] = "{$name} timestamp";
        return $this;
    }

    /**
     * Add timestamps (created_at and updated_at)
     */
    public function timestamps()
    {
        $this->columns[] = "created_at timestamp DEFAULT CURRENT_TIMESTAMP";
        $this->columns[] = "updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP";
        return $this;
    }

    /**
     * Add a nullable column
     */
    public function nullable()
    {
        if (!empty($this->columns)) {
            $lastColumn = array_pop($this->columns);
            $this->columns[] = $lastColumn . ' NULL';
        }
        return $this;
    }

    /**
     * Add a default value
     */
    public function default($value)
    {
        if (!empty($this->columns)) {
            $lastColumn = array_pop($this->columns);
            $this->columns[] = $lastColumn . " DEFAULT '{$value}'";
        }
        return $this;
    }

    /**
     * Add an index
     */
    public function index($columns, $name = null)
    {
        $columns = is_array($columns) ? implode(',', $columns) : $columns;
        $name = $name ?: "idx_{$this->table}_" . str_replace(',', '_', $columns);
        $this->indexes[] = "INDEX {$name} ({$columns})";
        return $this;
    }

    /**
     * Add a unique index
     */
    public function unique($columns, $name = null)
    {
        $columns = is_array($columns) ? implode(',', $columns) : $columns;
        $name = $name ?: "uniq_{$this->table}_" . str_replace(',', '_', $columns);
        $this->indexes[] = "UNIQUE INDEX {$name} ({$columns})";
        return $this;
    }

    /**
     * Add a foreign key
     */
    public function foreign($column, $name = null)
    {
        $name = $name ?: "fk_{$this->table}_{$column}";
        $this->foreignKeys[] = [
            'name' => $name,
            'column' => $column
        ];
        return $this;
    }

    /**
     * References a table
     */
    public function references($column)
    {
        if (!empty($this->foreignKeys)) {
            $lastFk = array_pop($this->foreignKeys);
            $lastFk['references'] = $column;
            $this->foreignKeys[] = $lastFk;
        }
        return $this;
    }

    /**
     * On a table
     */
    public function on($table)
    {
        if (!empty($this->foreignKeys)) {
            $lastFk = array_pop($this->foreignKeys);
            $lastFk['on'] = $table;
            $this->foreignKeys[] = $lastFk;
        }
        return $this;
    }

    /**
     * Generate the SQL for the table
     */
    public function toSql()
    {
        $sql = "CREATE TABLE {$this->table} (";
        $parts = [];

        // Add columns
        $parts = array_merge($parts, $this->columns);

        // Add indexes
        $parts = array_merge($parts, $this->indexes);

        // Add foreign keys
        foreach ($this->foreignKeys as $fk) {
            $parts[] = "CONSTRAINT {$fk['name']} FOREIGN KEY ({$fk['column']}) REFERENCES {$fk['on']}({$fk['references']})";
        }

        $sql .= implode(', ', $parts);
        $sql .= ")";

        return $sql;
    }
}
