<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grade>
 */
class GradeFactory extends Factory
{
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 12);

        return [
            'level_id' => Level::factory(),
            'name' => "Kelas {$number}",
            'slug' => "kelas-{$number}-".fake()->unique()->numberBetween(100, 999),
            'number' => $number,
            'sort_order' => $number,
            'is_active' => true,
        ];
    }
}
