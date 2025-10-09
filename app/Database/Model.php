<?php

namespace Figarts\Skeleton\Database;

use Figarts\Skeleton\Application;

/**
 * Base Model Class
 * 
 * Provides Laravel-like model functionality
 */
abstract class Model
{
    /**
     * The table associated with the model
     */
    protected $table;

    /**
     * The primary key for the model
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable
     */
    protected $fillable = [];

    /**
     * The attributes that should be hidden for arrays
     */
    protected $hidden = [];

    /**
     * The attributes that should be cast
     */
    protected $casts = [];

    /**
     * The model's attributes
     */
    protected $attributes = [];

    /**
     * The model's original attributes
     */
    protected $original = [];

    /**
     * Indicates if the model exists
     */
    public $exists = false;

    /**
     * Create a new model instance
     */
    public function __construct(array $attributes = [])
    {
        $this->fill($attributes);
    }

    /**
     * Fill the model with an array of attributes
     */
    public function fill(array $attributes)
    {
        foreach ($attributes as $key => $value) {
            if ($this->isFillable($key)) {
                $this->setAttribute($key, $value);
            }
        }

        return $this;
    }

    /**
     * Determine if the given attribute may be mass assigned
     */
    public function isFillable($key)
    {
        if (in_array($key, $this->fillable)) {
            return true;
        }

        if ($this->isGuarded($key)) {
            return false;
        }

        return empty($this->fillable) && !str_starts_with($key, '_');
    }

    /**
     * Determine if the given key is guarded
     */
    public function isGuarded($key)
    {
        return in_array($key, $this->guarded ?? []);
    }

    /**
     * Set a given attribute on the model
     */
    public function setAttribute($key, $value)
    {
        $this->attributes[$key] = $value;
    }

    /**
     * Get an attribute from the model
     */
    public function getAttribute($key)
    {
        if (array_key_exists($key, $this->attributes)) {
            return $this->attributes[$key];
        }

        return null;
    }

    /**
     * Get all of the current attributes on the model
     */
    public function getAttributes()
    {
        return $this->attributes;
    }

    /**
     * Get the model's original attribute values
     */
    public function getOriginal($key = null)
    {
        if ($key === null) {
            return $this->original;
        }

        return $this->original[$key] ?? null;
    }

    /**
     * Save the model to the database
     */
    public function save()
    {
        if ($this->exists) {
            return $this->update();
        }

        return $this->insert();
    }

    /**
     * Insert the model into the database
     */
    protected function insert()
    {
        $attributes = $this->getAttributes();
        
        $result = $this->newQuery()->insert($attributes);
        
        if ($result) {
            $this->exists = true;
            $this->original = $this->attributes;
            
            if (isset($attributes[$this->primaryKey])) {
                $this->setAttribute($this->primaryKey, $attributes[$this->primaryKey]);
            }
        }

        return $result;
    }

    /**
     * Update the model in the database
     */
    protected function update()
    {
        $dirty = $this->getDirty();
        
        if (empty($dirty)) {
            return true;
        }

        $result = $this->newQuery()
            ->where($this->primaryKey, $this->getAttribute($this->primaryKey))
            ->update($dirty);

        if ($result) {
            $this->original = $this->attributes;
        }

        return $result;
    }

    /**
     * Delete the model from the database
     */
    public function delete()
    {
        if (!$this->exists) {
            return false;
        }

        $result = $this->newQuery()
            ->where($this->primaryKey, $this->getAttribute($this->primaryKey))
            ->delete();

        if ($result) {
            $this->exists = false;
        }

        return $result;
    }

    /**
     * Get the dirty attributes
     */
    public function getDirty()
    {
        $dirty = [];

        foreach ($this->attributes as $key => $value) {
            if (!array_key_exists($key, $this->original) || $this->original[$key] !== $value) {
                $dirty[$key] = $value;
            }
        }

        return $dirty;
    }

    /**
     * Get a new query builder for the model's table
     */
    public function newQuery()
    {
        return $this->getConnection()->table($this->getTable());
    }

    /**
     * Get the database connection
     */
    public function getConnection()
    {
        return Application::getInstance()->make('db');
    }

    /**
     * Get the table associated with the model
     */
    public function getTable()
    {
        return $this->table ?: strtolower(class_basename($this)) . 's';
    }

    /**
     * Get the primary key for the model
     */
    public function getKeyName()
    {
        return $this->primaryKey;
    }

    /**
     * Get the value of the model's primary key
     */
    public function getKey()
    {
        return $this->getAttribute($this->getKeyName());
    }

    /**
     * Find a model by its primary key
     */
    public static function find($id)
    {
        $instance = new static();
        $result = $instance->newQuery()->where($instance->getKeyName(), $id)->first();
        
        if ($result) {
            $instance->fill((array) $result);
            $instance->exists = true;
            $instance->original = $instance->attributes;
        }

        return $result ? $instance : null;
    }

    /**
     * Find all models
     */
    public static function all()
    {
        $instance = new static();
        $results = $instance->newQuery()->get();
        
        $models = [];
        foreach ($results as $result) {
            $model = new static();
            $model->fill((array) $result);
            $model->exists = true;
            $model->original = $model->attributes;
            $models[] = $model;
        }

        return $models;
    }

    /**
     * Create a new model instance
     */
    public static function create(array $attributes = [])
    {
        $model = new static($attributes);
        $model->save();
        return $model;
    }

    /**
     * Handle dynamic method calls
     */
    public function __call($method, $parameters)
    {
        return $this->newQuery()->$method(...$parameters);
    }

    /**
     * Handle dynamic static method calls
     */
    public static function __callStatic($method, $parameters)
    {
        return (new static)->$method(...$parameters);
    }

    /**
     * Get an attribute value
     */
    public function __get($key)
    {
        return $this->getAttribute($key);
    }

    /**
     * Set an attribute value
     */
    public function __set($key, $value)
    {
        $this->setAttribute($key, $value);
    }

    /**
     * Check if an attribute exists
     */
    public function __isset($key)
    {
        return isset($this->attributes[$key]);
    }

    /**
     * Unset an attribute
     */
    public function __unset($key)
    {
        unset($this->attributes[$key]);
    }
}
