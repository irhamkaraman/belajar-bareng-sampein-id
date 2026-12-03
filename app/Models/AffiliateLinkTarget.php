<?php

namespace App\Models;

use Database\Factories\AffiliateLinkTargetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class AffiliateLinkTarget extends Model
{
    /** @use HasFactory<AffiliateLinkTargetFactory> */
    use HasFactory;

    protected $fillable = [
        'affiliate_link_id',
        'level_id',
        'grade_id',
        'subject_id',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('sampein.affiliate_links.active'));
        static::deleted(fn () => Cache::forget('sampein.affiliate_links.active'));
    }

    public function affiliateLink(): BelongsTo
    {
        return $this->belongsTo(AffiliateLink::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
