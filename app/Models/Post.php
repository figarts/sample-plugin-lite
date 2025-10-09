<?php

namespace Figarts\Skeleton\Models;

use Figarts\Skeleton\Database\Model;

/**
 * Post Model
 * 
 * Example model demonstrating Laravel-like functionality
 */
class Post extends Model
{
    /**
     * The table associated with the model
     */
    protected $table = 'posts';

    /**
     * The attributes that are mass assignable
     */
    protected $fillable = [
        'title',
        'content',
        'user_id',
        'status',
    ];

    /**
     * The attributes that should be cast
     */
    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Get the post's author
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the post's comments
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Scope a query to only include published posts
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include draft posts
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
}
