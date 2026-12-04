<?php

namespace App\Models;

use App\Enums\AffiliatePlatform;
use Database\Factories\AffiliateLinkFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AffiliateLink extends Model
{
    /** @use HasFactory<AffiliateLinkFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'platform',
        'description',
        'image_path',
        'meta_image_url',
        'button_text',
        'web_url',
        'android_url',
        'ios_url',
        'priority',
        'sort_order',
        'is_active',
        'starts_at',
        'ends_at',
        'max_display',
        'display_count',
    ];

    protected function casts(): array
    {
        return [
            'platform' => AffiliatePlatform::class,
            'priority' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'max_display' => 'integer',
            'display_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('sampein.affiliate_links.active'));
        static::deleted(fn () => Cache::forget('sampein.affiliate_links.active'));
        static::restored(fn () => Cache::forget('sampein.affiliate_links.active'));
    }

    public function targets(): HasMany
    {
        return $this->hasMany(AffiliateLinkTarget::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(AffiliateClick::class);
    }

    public function resolveImageUrl(): ?string
    {
        if (is_string($this->image_path) && trim($this->image_path) !== '') {
            $path = trim($this->image_path);

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            $normalized = ltrim($path, '/');

            if (str_starts_with($normalized, 'images/') || file_exists(public_path($normalized))) {
                return asset($normalized);
            }

            if (Storage::disk('public')->exists($normalized)) {
                return Storage::disk('public')->url($normalized);
            }

            if (file_exists(public_path('images/'.$normalized))) {
                return asset('images/'.$normalized);
            }

            if (! is_string($this->meta_image_url) || trim($this->meta_image_url) === '') {
                return Storage::disk('public')->url($normalized);
            }
        }

        if (is_string($this->meta_image_url) && trim($this->meta_image_url) !== '') {
            return trim($this->meta_image_url);
        }

        return null;
    }

    public function scopeActive($query)
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(function ($q) use ($now): void {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now): void {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->where(function ($q): void {
                $q->whereNull('max_display')->orWhereColumn('display_count', '<', 'max_display');
            });
    }
}
