<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'user_id',
        'type',
    ];

    protected $casts = [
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

    // Scopes
    public function scopeAgree($query)
    {
        return $query->where('type', 'agree');
    }

    public function scopeDisagree($query)
    {
        return $query->where('type', 'disagree');
    }

    public function scopeHype($query)
    {
        return $query->where('type', 'hype');
    }

    // Helper Methods
    public function isAgree()
    {
        return $this->type === 'agree';
    }

    public function isDisagree()
    {
        return $this->type === 'disagree';
    }

    public function isHype()
    {
        return $this->type === 'hype';
    }

    public function getIcon()
    {
        return match($this->type) {
            'agree' => '👍',
            'disagree' => '👎',
            'hype' => '🔥',
            default => '👍',
        };
    }

    public function getColor()
    {
        return match($this->type) {
            'agree' => '#10B981',
            'disagree' => '#EF4444',
            'hype' => '#F59E0B',
            default => '#64748B',
        };
    }

    // Update post counts when reaction is created/deleted
    protected static function boot()
    {
        parent::boot();

        static::created(function ($reaction) {
            $reaction->post->increment($reaction->type . '_count');
        });

        static::deleted(function ($reaction) {
            $reaction->post->decrement($reaction->type . '_count');
        });
    }
}
