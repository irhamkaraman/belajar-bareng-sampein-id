<?php

namespace App\Models;

use Database\Factories\AttemptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Attempt extends Model
{
    /** @use HasFactory<AttemptFactory> */
    use HasFactory;

    protected $fillable = [
        'uuid',
        'exam_set_id',
        'session_id',
        'participant_name',
        'started_at',
        'finished_at',
        'score',
        'total_points',
        'earned_points',
        'correct_count',
        'wrong_count',
        'is_passed',
        'ip_address',
        'user_agent',
        'explanation_unlocked_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'explanation_unlocked_at' => 'datetime',
            'score' => 'float',
            'total_points' => 'float',
            'earned_points' => 'float',
            'correct_count' => 'integer',
            'wrong_count' => 'integer',
            'is_passed' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Attempt $attempt): void {
            if (empty($attempt->uuid)) {
                $attempt->uuid = (string) Str::uuid();
            }
            if (empty($attempt->started_at)) {
                $attempt->started_at = now();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function examSet(): BelongsTo
    {
        return $this->belongsTo(ExamSet::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    public function affiliateClicks(): HasMany
    {
        return $this->hasMany(AffiliateClick::class);
    }

    public function isFinished(): bool
    {
        return $this->finished_at !== null;
    }

    public function isExplanationUnlocked(): bool
    {
        return $this->explanation_unlocked_at !== null;
    }
}
