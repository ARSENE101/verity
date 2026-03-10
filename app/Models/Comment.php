<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'case_id',
        'user_id',
        'parent_comment_id',
        'content',
        'type',
        'likes_count',
        'is_pinned',
        'is_featured',
        'is_flagged',
        'is_hidden',
        'moderation_note',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'is_featured' => 'boolean',
        'is_flagged' => 'boolean',
        'is_hidden' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function case()
    {
        return $this->belongsTo(\App\Models\CaseModel::class, 'case_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parentComment()
    {
        return $this->belongsTo(Comment::class, 'parent_comment_id');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_comment_id');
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

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_comment_id');
    }

    // Helper Methods
    public function isInterpretation()
    {
        return $this->type === 'interpretation';
    }

    public function isSupportingEvidence()
    {
        return $this->type === 'supporting_evidence';
    }

    public function isCounterpoint()
    {
        return $this->type === 'counterpoint';
    }

    public function isCritique()
    {
        return $this->type === 'critique';
    }

    public function getTypeColor()
    {
        return match($this->type) {
            'interpretation' => '#60A5FA', // Blue
            'supporting_evidence' => '#34D399', // Green
            'counterpoint' => '#F87171', // Red
            'critique' => '#FBBF24', // Amber
            default => '#9CA3AF', // Gray
        };
    }

    public function getTypeName()
    {
        return match($this->type) {
            'interpretation' => 'Interpretation',
            'supporting_evidence' => 'Supporting Evidence',
            'counterpoint' => 'Counterpoint',
            'critique' => 'Critique',
            default => 'Comment',
        };
    }

    public function incrementLikes()
    {
        $this->increment('likes_count');
    }

    public function pin()
    {
        $this->update(['is_pinned' => true]);
    }

    public function unpin()
    {
        $this->update(['is_pinned' => false]);
    }

    public function feature()
    {
        $this->update(['is_featured' => true]);
    }

    public function hide($reason = null)
    {
        $this->update([
            'is_hidden' => true,
            'moderation_note' => $reason,
        ]);
    }

    public function flag()
    {
        $this->update(['is_flagged' => true]);
    }
}
