<?php

namespace App\Enums;

enum AffiliateUnlockMode: string
{
    case AfterClick = 'after_click';
    case AfterCountdown = 'after_countdown';

    public function label(): string
    {
        return match ($this) {
            self::AfterClick => 'Setelah Klik Link Afiliasi',
            self::AfterCountdown => 'Setelah Hitung Mundur',
        };
    }
}
