<?php

namespace Figarts\Skeleton\Database\Query;

use Figarts\Skeleton\Database\Connection;

/**
 * Query Builder
 * 
 * Provides Laravel-like query building functionality
 */
class Builder
{
    /**
     * The database connection
     */
    protected $connection;

    /**
     * The table name
     */
    protected $table;

    /**
     * The query components
     */
    protected $select = [];
    protected $where = [];
    protected $orderBy = [];
    protected $groupBy = [];
    protected $having = [];
    protected $limit = null;
    protected $offset = null;
    protected $joins = [];

    /**
     * Create a new query builder instance
     */
    public function __construct(Connection $connection, $table)
    {
        $this->connection = $connection;
        $this->table = $table;
    }

    /**
     * Set the columns to be selected
     */
    public function select($columns = ['*'])
    {
        $this->select = is_array($columns) ? $columns : func_get_args();
        return $this;
    }

    /**
     * Add a where clause
     */
    public function where($column, $operator = null, $value = null)
    {
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $this->where[] = [
            'type' => 'where',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
        ];

        return $this;
    }

    /**
     * Add a where clause with OR
     */
    public function orWhere($column, $operator = null, $value = null)
    {
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $this->where[] = [
            'type' => 'orWhere',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
        ];

        return $this;
    }

    /**
     * Add a where in clause
     */
    public function whereIn($column, $values)
    {
        $this->where[] = [
            'type' => 'whereIn',
            'column' => $column,
            'values' => $values,
        ];

        return $this;
    }

    /**
     * Add a where not in clause
     */
    public function whereNotIn($column, $values)
    {
        $this->where[] = [
            'type' => 'whereNotIn',
            'column' => $column,
            'values' => $values,
        ];

        return $this;
    }

    /**
     * Add a where null clause
     */
    public function whereNull($column)
    {
        $this->where[] = [
            'type' => 'whereNull',
            'column' => $column,
        ];

        return $this;
    }

    /**
     * Add a where not null clause
     */
    public function whereNotNull($column)
    {
        $this->where[] = [
            'type' => 'whereNotNull',
            'column' => $column,
        ];

        return $this;
    }

    /**
     * Add an order by clause
     */
    public function orderBy($column, $direction = 'asc')
    {
        $this->orderBy[] = [
            'column' => $column,
            'direction' => strtolower($direction),
        ];

        return $this;
    }

    /**
     * Add a group by clause
     */
    public function groupBy($columns)
    {
        $this->groupBy = array_merge($this->groupBy, (array) $columns);
        return $this;
    }

    /**
     * Add a having clause
     */
    public function having($column, $operator = null, $value = null)
    {
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $this->having[] = [
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
        ];

        return $this;
    }

    /**
     * Set the limit
     */
    public function limit($limit)
    {
        $this->limit = $limit;
        return $this;
    }

    /**
     * Set the offset
     */
    public function offset($offset)
    {
        $this->offset = $offset;
        return $this;
    }

    /**
     * Add a join clause
     */
    public function join($table, $first, $operator = null, $second = null, $type = 'inner')
    {
        if (func_num_args() === 3) {
            $second = $operator;
            $operator = '=';
        }

        $this->joins[] = [
            'type' => $type,
            'table' => $table,
            'first' => $first,
            'operator' => $operator,
            'second' => $second,
        ];

        return $this;
    }

    /**
     * Add a left join clause
     */
    public function leftJoin($table, $first, $operator = null, $second = null)
    {
        return $this->join($table, $first, $operator, $second, 'left');
    }

    /**
     * Add a right join clause
     */
    public function rightJoin($table, $first, $operator = null, $second = null)
    {
        return $this->join($table, $first, $operator, $second, 'right');
    }

    /**
     * Execute the query and get all results
     */
    public function get()
    {
        return $this->connection->query($this->toSql(), $this->getBindings());
    }

    /**
     * Execute the query and get the first result
     */
    public function first()
    {
        $results = $this->limit(1)->get();
        return !empty($results) ? $results[0] : null;
    }

    /**
     * Execute the query and get a single value
     */
    public function value($column)
    {
        $result = $this->select($column)->first();
        return $result ? $result->$column : null;
    }

    /**
     * Count the number of records
     */
    public function count()
    {
        $result = $this->select('COUNT(*) as count')->first();
        return $result ? (int) $result->count : 0;
    }

    /**
     * Insert a new record
     */
    public function insert($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '%s'));
        $values = array_values($data);

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";

        return $this->connection->execute($sql, $values);
    }

    /**
     * Update records
     */
    public function update($data)
    {
        $set = [];
        $values = [];

        foreach ($data as $column => $value) {
            $set[] = "{$column} = %s";
            $values[] = $value;
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $set);
        $sql .= $this->compileWhere();
        $values = array_merge($values, $this->getWhereBindings());

        return $this->connection->execute($sql, $values);
    }

    /**
     * Delete records
     */
    public function delete()
    {
        $sql = "DELETE FROM {$this->table}";
        $sql .= $this->compileWhere();

        return $this->connection->execute($sql, $this->getWhereBindings());
    }

    /**
     * Get the SQL query string
     */
    public function toSql()
    {
        $sql = "SELECT " . implode(', ', $this->select ?: ['*']);
        $sql .= " FROM {$this->table}";

        // Add joins
        foreach ($this->joins as $join) {
            $sql .= " {$join['type']} JOIN {$join['table']} ON {$join['first']} {$join['operator']} {$join['second']}";
        }

        // Add where clauses
        $sql .= $this->compileWhere();

        // Add group by
        if (!empty($this->groupBy)) {
            $sql .= " GROUP BY " . implode(', ', $this->groupBy);
        }

        // Add having clauses
        if (!empty($this->having)) {
            $sql .= $this->compileHaving();
        }

        // Add order by
        if (!empty($this->orderBy)) {
            $orderBy = [];
            foreach ($this->orderBy as $order) {
                $orderBy[] = "{$order['column']} {$order['direction']}";
            }
            $sql .= " ORDER BY " . implode(', ', $orderBy);
        }

        // Add limit and offset
        if ($this->limit) {
            $sql .= " LIMIT {$this->limit}";
            if ($this->offset) {
                $sql .= " OFFSET {$this->offset}";
            }
        }

        return $sql;
    }

    /**
     * Compile the where clauses
     */
    protected function compileWhere()
    {
        if (empty($this->where)) {
            return '';
        }

        $sql = ' WHERE ';
        $conditions = [];

        foreach ($this->where as $where) {
            switch ($where['type']) {
                case 'where':
                    $conditions[] = "{$where['column']} {$where['operator']} %s";
                    break;
                case 'orWhere':
                    $conditions[] = "OR {$where['column']} {$where['operator']} %s";
                    break;
                case 'whereIn':
                    $placeholders = implode(', ', array_fill(0, count($where['values']), '%s'));
                    $conditions[] = "{$where['column']} IN ({$placeholders})";
                    break;
                case 'whereNotIn':
                    $placeholders = implode(', ', array_fill(0, count($where['values']), '%s'));
                    $conditions[] = "{$where['column']} NOT IN ({$placeholders})";
                    break;
                case 'whereNull':
                    $conditions[] = "{$where['column']} IS NULL";
                    break;
                case 'whereNotNull':
                    $conditions[] = "{$where['column']} IS NOT NULL";
                    break;
            }
        }

        return $sql . implode(' ', $conditions);
    }

    /**
     * Compile the having clauses
     */
    protected function compileHaving()
    {
        if (empty($this->having)) {
            return '';
        }

        $sql = ' HAVING ';
        $conditions = [];

        foreach ($this->having as $having) {
            $conditions[] = "{$having['column']} {$having['operator']} %s";
        }

        return $sql . implode(' AND ', $conditions);
    }

    /**
     * Get the where clause bindings
     */
    protected function getWhereBindings()
    {
        $bindings = [];

        foreach ($this->where as $where) {
            if (isset($where['value'])) {
                $bindings[] = $where['value'];
            } elseif (isset($where['values'])) {
                $bindings = array_merge($bindings, $where['values']);
            }
        }

        return $bindings;
    }

    /**
     * Get the query bindings
     */
    public function getBindings()
    {
        return $this->getWhereBindings();
    }
}
