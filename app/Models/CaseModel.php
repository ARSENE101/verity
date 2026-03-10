<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CaseModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cases'; // Explicitly set table name

    protected $fillable = [
        'uuid',
        'user_id',
        'title',
        'claim_statement',
        'case_type',
        'status',
        'parent_case_id',
        'stake_pool',
        'minimum_stake',
        'view_count',
        'closed_at',
    ];

    protected $casts = [
        'stake_pool' => 'decimal:2',
        'minimum_stake' => 'decimal:2',
        'closed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($case) {
            if (empty($case->uuid)) {
                $case->uuid = Str::uuid();
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function evidence()
    {
        return $this->hasMany(Evidence::class, 'case_id');
    }

    public function verdict()
    {
        return $this->hasOne(Verdict::class, 'case_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'case_id');
    }

    // Case Graph Relationships
    public function parentCase()
    {
        return $this->belongsTo(\App\Models\CaseModel::class, 'parent_case_id');
    }

    public function childCases()
    {
        return $this->hasMany(\App\Models\CaseModel::class, 'parent_case_id');
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeReviewing($query)
    {
        return $query->where('status', 'reviewing');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeOriginal($query)
    {
        return $query->where('case_type', 'original');
    }

    public function scopeChallenge($query)
    {
        return $query->where('case_type', 'challenge');
    }

    // Helper Methods
    public function isOpen()
    {
        return $this->status === 'open';
    }

    public function isClosed()
    {
        return $this->status === 'closed';
    }

    public function hasVerdict()
    {
        return $this->verdict()->exists();
    }

    public function incrementViews()
    {
        $this->increment('view_count');
    }

    public function close()
    {
        $this->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);
    }

    // Route key (use UUID instead of ID)
    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
