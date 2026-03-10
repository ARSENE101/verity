<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'content',
        'type',
        'status',
        'agree_count',
        'disagree_count',
        'comment_count',
        'hype_count',
        'view_count',
        'media_path',
        'media_type',
    ];

    protected $casts = [
        'agree_count' => 'integer',
        'disagree_count' => 'integer',
        'comment_count' => 'integer',
        'hype_count' => 'integer',
        'view_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function comments()
    {
        return $this->hasMany(PostComment::class)->whereNull('parent_comment_id');
    }

    public function allComments()
    {
        return $this->hasMany(PostComment::class);
    }

    // Scopes
    public function scopeNormal($query)
    {
        return $query->where('status', 'normal');
    }

    public function scopeUpgraded($query)
    {
        return $query->where('status', 'upgraded');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopePopular($query)
    {
        return $query->orderByRaw('(agree_count + disagree_count + comment_count + hype_count) DESC');
    }

    // Helper Methods
    public function isNormal()
    {
        return $this->status === 'normal';
    }

    public function isUpgraded()
    {
        return $this->status === 'upgraded';
    }

    public function isVerified()
    {
        return $this->status === 'verified';
    }

    public function canBeUpgraded()
    {
        return $this->status === 'normal';
    }

    public function incrementViews()
    {
        $this->increment('view_count');
    }

    public function getEngagementScore()
    {
        return $this->agree_count + $this->disagree_count + $this->comment_count + ($this->hype_count * 2);
    }

    public function getDebateIntensity()
    {
        $total = $this->agree_count + $this->disagree_count;
        if ($total === 0) return 0;
        
        $ratio = min($this->agree_count, $this->disagree_count) / max($this->agree_count, $this->disagree_count, 1);
        return round($ratio * 100);
    }

    public function userReaction($userId)
    {
        return $this->reactions()->where('user_id', $userId)->first();
    }

    public function hasMedia()
    {
        return !empty($this->media_path);
    }

    public function getTypeColor()
    {
        return match($this->type) {
            'opinion' => '#64748B',
            'prediction' => '#3B82F6',
            'fact' => '#10B981',
            default => '#64748B',
        };
    }

    public function getTypeName()
    {
        return match($this->type) {
            'opinion' => 'Opinion',
            'prediction' => 'Prediction',
            'fact' => 'Fact',
            default => 'Post',
        };
    }

    public function getStatusBadge()
    {
        return match($this->status) {
            'normal' => '',
            'upgraded' => 'Claim',
            'locked' => 'Locked',
            'verified' => 'Verified',
            default => '',
        };
    }
}
