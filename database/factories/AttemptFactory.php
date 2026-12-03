<?php

namespace Database\Factories;

use App\Models\Attempt;
use App\Models\ExamSet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Attempt>
 */
class AttemptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid' => (string) Str::uuid(),
            'exam_set_id' => ExamSet::factory(),
            'session_id' => Str::random(32),
            'participant_name' => fake()->firstName(),
            'started_at' => now(),
            'finished_at' => null,
            'score' => null,
            'total_points' => 0,
            'earned_points' => 0,
            'correct_count' => 0,
            'wrong_count' => 0,
            'is_passed' => null,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PestTest/1.0',
            'explanation_unlocked_at' => null,
        ];
    }
}
