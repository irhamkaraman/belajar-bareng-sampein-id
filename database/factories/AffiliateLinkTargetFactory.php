<?php

namespace Database\Factories;

use App\Models\AffiliateLink;
use App\Models\AffiliateLinkTarget;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AffiliateLinkTarget>
 */
class AffiliateLinkTargetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'affiliate_link_id' => AffiliateLink::factory(),
            'level_id' => null,
            'grade_id' => null,
            'subject_id' => null,
        ];
    }
}
