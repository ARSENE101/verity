<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'reputation_score',
        'accuracy_rating',
        'token_balance',
        'lifetime_earnings',
        'user_type',
        'bio',
        'avatar',
        'expertise_areas',
        'is_verified',
        'verified_at',
        'cases_created',
        'cases_won',
        'cases_lost',
        'verdicts_issued',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'reputation_score' => 'integer',
            'accuracy_rating' => 'decimal:2',
            'token_balance' => 'decimal:2',
            'lifetime_earnings' => 'decimal:2',
            'expertise_areas' => 'array',
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
            'cases_created' => 'integer',
            'cases_won' => 'integer',
            'cases_lost' => 'integer',
            'verdicts_issued' => 'integer',
        ];
    }

    // Relationships
    public function cases()
    {
        return $this->hasMany(\App\Models\CaseModel::class);
    }

    public function evidence()
    {
        return $this->hasMany(Evidence::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // New Post relationships
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function postComments()
    {
        return $this->hasMany(PostComment::class);
    }

    // Scopes
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeJudges($query)
    {
        return $query->where('user_type', 'judge');
    }

    public function scopeExperts($query)
    {
        return $query->where('user_type', 'expert');
    }

    public function scopeCreators($query)
    {
        return $query->where('user_type', 'creator');
    }

    // Helper Methods
    public function isJudge()
    {
        return $this->user_type === 'judge';
    }

    public function isExpert()
    {
        return $this->user_type === 'expert';
    }

    public function isCreator()
    {
        return $this->user_type === 'creator';
    }

    public function isAdmin()
    {
        return $this->user_type === 'admin';
    }

    public function isVerified()
    {
        return $this->is_verified;
    }

    public function getWinRate()
    {
        $totalCases = $this->cases_won + $this->cases_lost;
        if ($totalCases === 0) {
            return 0;
        }
        return round(($this->cases_won / $totalCases) * 100, 2);
    }

    public function addTokens($amount)
    {
        $this->increment('token_balance', $amount);
        $this->increment('lifetime_earnings', $amount);
    }

    public function deductTokens($amount)
    {
        if ($this->token_balance >= $amount) {
            $this->decrement('token_balance', $amount);
            return true;
        }
        return false;
    }

    public function incrementReputation($points = 1)
    {
        $this->increment('reputation_score', $points);
    }

    public function decrementReputation($points = 1)
    {
        $this->decrement('reputation_score', $points);
    }

    public function updateAccuracy()
    {
        // Calculate accuracy based on cases won vs lost
        $totalCases = $this->cases_won + $this->cases_lost;
        if ($totalCases > 0) {
            $accuracy = ($this->cases_won / $totalCases) * 100;
            $this->update(['accuracy_rating' => round($accuracy, 2)]);
        }
    }

    public function getReputationBadgeColor()
    {
        if ($this->reputation_score >= 1000) {
            return '#FCD34D'; // Gold
        } elseif ($this->reputation_score >= 500) {
            return '#A78BFA'; // Purple
        } elseif ($this->reputation_score >= 100) {
            return '#60A5FA'; // Blue
        } else {
            return '#9CA3AF'; // Gray
        }
    }
}
