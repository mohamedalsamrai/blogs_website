<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder; 

class Blog extends Model
{
    protected $fillable = ['title', 'content', 'user_id', 'image','category'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }
    public function scopeCategory(Builder $query, string $category)
    {
        return $query->where('category', $category)->latest();
    }
}
