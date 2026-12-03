<?php

namespace App\Models;

use Database\Factories\GradeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grade extends Model
{
    /** @use HasFactory<GradeFactory> */
    use HasFactory;

    protected $fillable = [
        'level_id',
        'name',
        'slug',
        'number',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function examSets(): HasMany
    {
        return $this->hasMany(ExamSet::class);
    }

    public function affiliateLinkTargets(): HasMany
    {
        return $this->hasMany(AffiliateLinkTarget::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('number');
    }
}
