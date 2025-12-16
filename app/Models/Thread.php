<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Thread extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'body',
        'slug',
        'is_locked',
        'is_pinned',
        'type',
        'views_count',
        'image_path',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
        'is_pinned' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($thread) {
            if (empty($thread->slug)) {
                $thread->slug = Str::slug($thread->title) . '-' . time();
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function votes()
    {
        return $this->morphMany(Vote::class, 'votable');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'thread_tag')->withTimestamps();
    }

    public function poll()
    {
        return $this->hasOne(Poll::class);
    }

    public function event()
    {
        return $this->hasOne(Event::class);
    }

    // Helper methods
    public function getVoteScoreAttribute()
    {
        return $this->votes()->sum('value');
    }

    public function hasReplies()
    {
        return $this->posts()->count() > 0;
    }
    public function replies()
    {
        return $this->hasMany(Post::class, 'thread_id');
    }
}
