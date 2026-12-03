<?php

namespace Database\Factories;

use App\Models\EssayAnswerKey;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EssayAnswerKey>
 */
class EssayAnswerKeyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'question_id' => Question::factory()->essay(),
            'model_answer' => fake()->sentence(),
            'keywords' => [
                ['keyword' => 'fotosintesis', 'weight' => 1],
                ['keyword' => 'klorofil', 'weight' => 1],
            ],
            'min_keyword_ratio' => 0.5,
        ];
    }
}
