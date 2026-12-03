<?php

use App\Enums\QuestionType;
use App\Models\Attempt;
use App\Models\EssayAnswerKey;
use App\Models\ExamSet;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('scoring service evaluates multiple choice questions accurately', function (): void {
    $examSet = ExamSet::factory()->create(['pass_score' => 70]);

    $q1 = Question::factory()->create(['exam_set_id' => $examSet->id, 'points' => 10, 'sort_order' => 1]);
    $q1Correct = QuestionOption::factory()->create(['question_id' => $q1->id, 'label' => 'A', 'is_correct' => true]);
    QuestionOption::factory()->create(['question_id' => $q1->id, 'label' => 'B', 'is_correct' => false]);

    $q2 = Question::factory()->create(['exam_set_id' => $examSet->id, 'points' => 10, 'sort_order' => 2]);
    QuestionOption::factory()->create(['question_id' => $q2->id, 'label' => 'A', 'is_correct' => true]);
    $q2Wrong = QuestionOption::factory()->create(['question_id' => $q2->id, 'label' => 'B', 'is_correct' => false]);

    $attempt = Attempt::factory()->create(['exam_set_id' => $examSet->id]);

    $result = app(ScoringService::class)->scoreAttempt($attempt, [
        $q1->id => $q1Correct->id,
        $q2->id => $q2Wrong->id,
    ]);

    expect($result->finished_at)->not->toBeNull()
        ->and($result->total_points)->toBe(20.0)
        ->and($result->earned_points)->toBe(10.0)
        ->and($result->score)->toBe(50.0)
        ->and($result->correct_count)->toBe(1)
        ->and($result->wrong_count)->toBe(1)
        ->and($result->is_passed)->toBeFalse();
});

test('scoring service evaluates essay keywords with normalization and weights', function (): void {
    $examSet = ExamSet::factory()->create(['pass_score' => 60]);

    $mc = Question::factory()->create(['exam_set_id' => $examSet->id, 'points' => 40, 'sort_order' => 1]);
    $mcRight = QuestionOption::factory()->create(['question_id' => $mc->id, 'label' => 'A', 'is_correct' => true]);

    $essay = Question::factory()->essay()->create([
        'exam_set_id' => $examSet->id,
        'type' => QuestionType::Essay,
        'points' => 60,
        'sort_order' => 2,
    ]);

    EssayAnswerKey::factory()->create([
        'question_id' => $essay->id,
        'keywords' => [
            ['keyword' => 'klorofil', 'weight' => 2],
            ['keyword' => 'oksigen', 'weight' => 1],
            ['keyword' => 'cahaya', 'weight' => 1],
        ],
        'min_keyword_ratio' => 0.5,
    ]);

    $attempt = Attempt::factory()->create(['exam_set_id' => $examSet->id]);

    // Mentions "KLOROFIL!" and "Oksigen," => weight 3 / 4 = 0.75 >= 0.5 => essay points = 45, total = 85
    $result = app(ScoringService::class)->scoreAttempt($attempt, [
        $mc->id => $mcRight->id,
        $essay->id => 'Tumbuhan memakai KLOROFIL! untuk menghasilkan Oksigen.',
    ]);

    expect($result->total_points)->toBe(100.0)
        ->and($result->earned_points)->toBe(85.0)
        ->and($result->score)->toBe(85.0)
        ->and($result->correct_count)->toBe(2)
        ->and($result->wrong_count)->toBe(0)
        ->and($result->is_passed)->toBeTrue();
});
