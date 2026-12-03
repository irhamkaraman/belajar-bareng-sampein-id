<?php

namespace App\Enums;

enum AffiliatePlatform: string
{
    case Tiktok = 'tiktok';
    case Shopee = 'shopee';
    case Tokopedia = 'tokopedia';
    case Lazada = 'lazada';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Tiktok => 'TikTok Shop',
            self::Shopee => 'Shopee',
            self::Tokopedia => 'Tokopedia',
            self::Lazada => 'Lazada',
            self::Other => 'Lainnya',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Tiktok => 'gray',
            self::Shopee => 'warning',
            self::Tokopedia => 'success',
            self::Lazada => 'info',
            self::Other => 'primary',
        };
    }
}
