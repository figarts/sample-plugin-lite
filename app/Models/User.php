<?php

namespace Figarts\Skeleton\Models;

use Figarts\Skeleton\Database\Model;

/**
 * User Model
 * 
 * Example model demonstrating Laravel-like functionality
 */
class User extends Model
{
    /**
     * The table associated with the model
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be cast
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the user's posts
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Get the user's profile
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
}
