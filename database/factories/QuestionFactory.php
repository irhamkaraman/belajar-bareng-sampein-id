<?php

namespace Database\Factories;

use App\Enums\QuestionType;
use App\Models\ExamSet;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'exam_set_id' => ExamSet::factory(),
            'type' => QuestionType::MultipleChoice,
            'body' => '<p>'.fake()->sentence().'</p>',
            'image_path' => null,
            'points' => 10,
            'explanation' => '<p>'.fake()->paragraph().'</p>',
            'sort_order' => 1,
        ];
    }

    public function essay(): static
    {
        return $this->state(fn (): array => [
            'type' => QuestionType::Essay,
        ]);
    }
}
