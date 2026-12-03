<?php

namespace Database\Factories;

use App\Models\ExamSet;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ExamSet>
 */
class ExamSetFactory extends Factory
{
    public function definition(): array
    {
        $title = 'Latihan '.fake()->words(3, true);

        return [
            'subject_id' => Subject::factory(),
            'grade_id' => Grade::factory(),
            'title' => ucfirst($title),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'description' => fake()->sentence(),
            'duration_minutes' => 20,
            'pass_score' => 70,
            'shuffle_questions' => false,
            'shuffle_options' => false,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
