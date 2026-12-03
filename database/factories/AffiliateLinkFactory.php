<?php

namespace Database\Factories;

use App\Enums\AffiliatePlatform;
use App\Models\AffiliateLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AffiliateLink>
 */
class AffiliateLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(4, true),
            'platform' => fake()->randomElement(AffiliatePlatform::cases()),
            'description' => fake()->sentence(),
            'image_path' => null,
            'button_text' => 'Cek Sekarang',
            'web_url' => 'https://shopee.co.id/product/123456',
            'android_url' => null,
            'ios_url' => null,
            'priority' => 0,
            'sort_order' => 0,
            'is_active' => true,
            'starts_at' => null,
            'ends_at' => null,
            'max_display' => null,
            'display_count' => 0,
        ];
    }
}
