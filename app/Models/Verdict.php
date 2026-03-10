<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verdict extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id',
        'correctness_percentage',
        'ai_explanation',
        'evidence_summary',
        'judge_panel',
        'human_verified',
        'human_verified_at',
        'verdict_type',
        'ai_model_used',
        'finalized_at',
        'is_locked',
        'lock_hash',
    ];

    protected $casts = [
        'correctness_percentage' => 'decimal:2',
        'judge_panel' => 'array',
        'human_verified' => 'boolean',
        'human_verified_at' => 'datetime',
        'finalized_at' => 'datetime',
        'is_locked' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function case()
    {
        return $this->belongsTo(\App\Models\CaseModel::class, 'case_id');
    }

    // Scopes
    public function scopeHumanVerified($query)
    {
        return $query->where('human_verified', true);
    }

    public function scopeAiOnly($query)
    {
        return $query->where('verdict_type', 'ai_only');
    }

    // Helper Methods
    public function isLocked()
    {
        return $this->is_locked;
    }

    public function isHumanVerified()
    {
        return $this->human_verified;
    }

    public function finalize()
    {
        $this->update([
            'finalized_at' => now(),
            'is_locked' => true,
            'lock_hash' => $this->generateLockHash(),
        ]);
    }

    public function addHumanVerification(array $judgeIds)
    {
        $this->update([
            'judge_panel' => $judgeIds,
            'human_verified' => true,
            'human_verified_at' => now(),
            'verdict_type' => 'ai_human_verified',
        ]);
    }

    private function generateLockHash()
    {
        // Generate cryptographic proof of immutability
        $data = json_encode([
            'case_id' => $this->case_id,
            'correctness_percentage' => $this->correctness_percentage,
            'finalized_at' => $this->finalized_at,
        ]);
        
        return hash('sha256', $data);
    }

    public function getCorrectnessFormatted()
    {
        return number_format($this->correctness_percentage, 2) . '%';
    }

    public function getInversePercentage()
    {
        return 100 - $this->correctness_percentage;
    }

    // Prevent updates after locking
    protected static function boot()
    {
        parent::boot();

        static::updating(function ($verdict) {
            if ($verdict->is_locked && $verdict->isDirty()) {
                throw new \Exception('Cannot modify a locked verdict. Verdicts are immutable once finalized.');
            }
        });
    }
}
