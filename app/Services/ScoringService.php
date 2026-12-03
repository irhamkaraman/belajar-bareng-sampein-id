<?php

namespace App\Services;

use App\Enums\QuestionType;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class ScoringService
{
    /**
     * Evaluate all submitted answers for an attempt and persist the final score.
     *
     * @param  array<int|string, mixed>  $submittedAnswers  Keyed by question ID: ['mc' => optionId, 'essay' => text] or raw value
     */
    public function scoreAttempt(Attempt $attempt, array $submittedAnswers): Attempt
    {
        return DB::transaction(function () use ($attempt, $submittedAnswers): Attempt {
            $examSet = $attempt->examSet()->with([
                'questions.options',
                'questions.essayAnswerKey',
            ])->firstOrFail();

            $totalPoints = 0.0;
            $earnedPoints = 0.0;
            $correctCount = 0;
            $wrongCount = 0;

            foreach ($examSet->questions as $question) {
                $questionPoints = (float) $question->points;
                $totalPoints += $questionPoints;

                $rawAnswer = $submittedAnswers[$question->id] ?? ($submittedAnswers[(string) $question->id] ?? null);

                if ($question->type === QuestionType::MultipleChoice) {
                    $result = $this->evaluateMultipleChoice($question, $rawAnswer);
                } else {
                    $result = $this->evaluateEssay($question, is_string($rawAnswer) ? $rawAnswer : null);
                }

                AttemptAnswer::query()->updateOrCreate(
                    [
                        'attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'selected_option_id' => $result['selected_option_id'],
                        'essay_answer' => $result['essay_answer'],
                        'is_correct' => $result['is_correct'],
                        'earned_points' => $result['earned_points'],
                    ]
                );

                $earnedPoints += $result['earned_points'];

                if ($result['is_correct']) {
                    $correctCount++;
                } else {
                    $wrongCount++;
                }
            }

            $score = $totalPoints > 0
                ? round(($earnedPoints / $totalPoints) * 100, 2)
                : 0.0;

            $isPassed = $score >= (float) $examSet->pass_score;

            $attempt->update([
                'finished_at' => now(),
                'score' => $score,
                'total_points' => round($totalPoints, 2),
                'earned_points' => round($earnedPoints, 2),
                'correct_count' => $correctCount,
                'wrong_count' => $wrongCount,
                'is_passed' => $isPassed,
            ]);

            return $attempt->refresh();
        });
    }

    /**
     * @return array{selected_option_id: ?int, essay_answer: ?string, is_correct: bool, earned_points: float}
     */
    private function evaluateMultipleChoice(Question $question, mixed $rawOptionId): array
    {
        $selectedOptionId = is_numeric($rawOptionId) ? (int) $rawOptionId : null;
        $matchedOption = $selectedOptionId
            ? $question->options->firstWhere('id', $selectedOptionId)
            : null;

        $isCorrect = $matchedOption !== null && (bool) $matchedOption->is_correct;

        return [
            'selected_option_id' => $matchedOption?->id,
            'essay_answer' => null,
            'is_correct' => $isCorrect,
            'earned_points' => $isCorrect ? (float) $question->points : 0.0,
        ];
    }

    /**
     * @return array{selected_option_id: ?int, essay_answer: ?string, is_correct: bool, earned_points: float}
     */
    private function evaluateEssay(Question $question, ?string $essayAnswer): array
    {
        $cleanAnswer = $essayAnswer !== null ? trim($essayAnswer) : '';
        $answerKey = $question->essayAnswerKey;

        if ($cleanAnswer === '' || $answerKey === null || empty($answerKey->keywords)) {
            return [
                'selected_option_id' => null,
                'essay_answer' => $cleanAnswer !== '' ? $cleanAnswer : null,
                'is_correct' => false,
                'earned_points' => 0.0,
            ];
        }

        $normalizedText = $this->normalizeText($cleanAnswer);
        $totalWeight = 0.0;
        $matchedWeight = 0.0;

        foreach ($answerKey->keywords as $entry) {
            if (! is_array($entry) || empty($entry['keyword'])) {
                continue;
            }

            $weight = max(0.0, (float) ($entry['weight'] ?? 1));
            $totalWeight += $weight;

            $normalizedKeyword = $this->normalizeText((string) $entry['keyword']);
            if ($normalizedKeyword !== '' && str_contains($normalizedText, $normalizedKeyword)) {
                $matchedWeight += $weight;
            }
        }

        if ($totalWeight <= 0.0) {
            return [
                'selected_option_id' => null,
                'essay_answer' => $cleanAnswer,
                'is_correct' => false,
                'earned_points' => 0.0,
            ];
        }

        $ratio = $matchedWeight / $totalWeight;
        $minRatio = (float) ($answerKey->min_keyword_ratio ?? 0.5);
        $earnedPoints = round((float) $question->points * $ratio, 2);
        $isCorrect = $ratio >= $minRatio;

        return [
            'selected_option_id' => null,
            'essay_answer' => $cleanAnswer,
            'is_correct' => $isCorrect,
            'earned_points' => $earnedPoints,
        ];
    }

    public function normalizeText(string $text): string
    {
        $lower = mb_strtolower($text, 'UTF-8');
        // Remove punctuation while keeping letters, numbers, spaces, and slash (e.g. fractions like 4/6)
        $cleaned = preg_replace('/[^\p{L}\p{N}\s\/]/u', ' ', $lower) ?? $lower;

        return trim(preg_replace('/\s+/u', ' ', $cleaned) ?? $cleaned);
    }
}
