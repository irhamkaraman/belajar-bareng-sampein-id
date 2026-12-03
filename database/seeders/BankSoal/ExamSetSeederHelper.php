<?php

namespace Database\Seeders\BankSoal;

use App\Enums\QuestionType;
use App\Models\EssayAnswerKey;
use App\Models\ExamSet;
use App\Models\Grade;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Subject;

class ExamSetSeederHelper
{
    /**
     * @param  array<int, array<string, mixed>>  $questions
     */
    public static function seed(
        string $subjectSlug,
        int $gradeNumber,
        string $slug,
        string $title,
        string $description,
        ?int $durationMinutes,
        int $sortOrder,
        array $questions,
    ): void {
        $subject = Subject::query()->where('slug', $subjectSlug)->firstOrFail();
        $grade = Grade::query()->where('number', $gradeNumber)->firstOrFail();

        $examSet = ExamSet::query()->updateOrCreate(
            ['slug' => $slug],
            [
                'subject_id' => $subject->id,
                'grade_id' => $grade->id,
                'title' => $title,
                'description' => $description,
                'duration_minutes' => $durationMinutes,
                'pass_score' => 70,
                'shuffle_questions' => false,
                'shuffle_options' => false,
                'is_published' => true,
                'sort_order' => $sortOrder,
            ]
        );

        if ($examSet->questions()->exists()) {
            return;
        }

        foreach ($questions as $index => $qData) {
            $type = $qData['type'] instanceof QuestionType
                ? $qData['type']
                : QuestionType::from((string) $qData['type']);

            $question = Question::query()->create([
                'exam_set_id' => $examSet->id,
                'type' => $type,
                'body' => $qData['body'],
                'points' => $qData['points'] ?? ($type === QuestionType::Essay ? 25 : 10),
                'explanation' => $qData['explanation'] ?? null,
                'sort_order' => $index + 1,
            ]);

            if ($type === QuestionType::MultipleChoice && ! empty($qData['options'])) {
                foreach ($qData['options'] as $optIndex => $opt) {
                    QuestionOption::query()->create([
                        'question_id' => $question->id,
                        'label' => $opt['label'],
                        'body' => $opt['body'],
                        'is_correct' => (bool) ($opt['is_correct'] ?? false),
                        'sort_order' => $optIndex + 1,
                    ]);
                }
            }

            if ($type === QuestionType::Essay && ! empty($qData['essay_key'])) {
                EssayAnswerKey::query()->create([
                    'question_id' => $question->id,
                    'model_answer' => $qData['essay_key']['model_answer'],
                    'keywords' => $qData['essay_key']['keywords'],
                    'min_keyword_ratio' => $qData['essay_key']['min_keyword_ratio'] ?? 0.5,
                ]);
            }
        }
    }
}
