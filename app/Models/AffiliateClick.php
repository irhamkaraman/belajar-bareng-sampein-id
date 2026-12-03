<?php

namespace App\Models;

use Database\Factories\AffiliateClickFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffiliateClick extends Model
{
    /** @use HasFactory<AffiliateClickFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'affiliate_link_id',
        'attempt_id',
        'device',
        'platform_os',
        'ip_address',
        'user_agent',
        'referrer',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (AffiliateClick $click): void {
            if (empty($click->created_at)) {
                $click->created_at = now();
            }
        });
    }

    public function affiliateLink(): BelongsTo
    {
        return $this->belongsTo(AffiliateLink::class);
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }
}
