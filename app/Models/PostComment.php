<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostComment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'post_id',
        'user_id',
        'parent_comment_id',
        'content',
        'stance',
        'likes_count',
        'is_pinned',
        'is_hidden',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'is_hidden' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parentComment()
    {
        return $this->belongsTo(PostComment::class, 'parent_comment_id');
    }

    public function replies()
    {
        return $this->hasMany(PostComment::class, 'parent_comment_id');
    }

    // Scopes
    public function scopeVisible($query)
    {
        return $query->where('is_hidden', false);
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_comment_id');
    }

    public function scopeSupports($query)
    {
        return $query->where('stance', 'supports');
    }

    public function scopeRefutes($query)
    {
        return $query->where('stance', 'refutes');
    }

    public function scopeNeutral($query)
    {
        return $query->where('stance', 'neutral');
    }

    // Helper Methods
    public function isSupporting()
    {
        return $this->stance === 'supports';
    }

    public function isRefuting()
    {
        return $this->stance === 'refutes';
    }

    public function isNeutral()
    {
        return $this->stance === 'neutral';
    }

    public function getStanceColor()
    {
        return match($this->stance) {
            'supports' => '#10B981',
            'refutes' => '#EF4444',
            'neutral' => '#64748B',
            default => '#64748B',
        };
    }

    public function getStanceName()
    {
        return match($this->stance) {
            'supports' => 'Supports',
            'refutes' => 'Refutes',
            'neutral' => 'Neutral',
            default => 'Comment',
        };
    }

    public function pin()
    {
        $this->update(['is_pinned' => true]);
    }

    public function unpin()
    {
        $this->update(['is_pinned' => false]);
    }

    public function hide()
    {
        $this->update(['is_hidden' => true]);
    }

    // Update post comment count
    protected static function boot()
    {
        parent::boot();

        static::created(function ($comment) {
            $comment->post->increment('comment_count');
        });

        static::deleted(function ($comment) {
            $comment->post->decrement('comment_count');
        });
    }
}
