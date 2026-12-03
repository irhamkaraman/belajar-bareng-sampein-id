<?php

namespace Database\Factories;

use App\Models\AffiliateClick;
use App\Models\AffiliateLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AffiliateClick>
 */
class AffiliateClickFactory extends Factory
{
    public function definition(): array
    {
        return [
            'affiliate_link_id' => AffiliateLink::factory(),
            'attempt_id' => null,
            'device' => 'desktop',
            'platform_os' => 'other',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0',
            'referrer' => null,
            'created_at' => now(),
        ];
    }
}
