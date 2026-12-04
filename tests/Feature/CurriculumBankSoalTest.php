<?php

use App\Enums\QuestionType;
use App\Models\ExamSet;
use App\Models\Question;
use App\Models\Subject;
use Database\Seeders\CurriculumSeeder;

test('curriculum seeder populates 20 subjects, 145 complete exam sets, and filters empty levels or grades cleanly', function (): void {
    $this->seed(CurriculumSeeder::class);

    expect(Subject::query()->count())->toBe(20)
        ->and(ExamSet::query()->published()->count())->toBe(145)
        ->and(Question::query()->count())->toBe(1015);

    // Every exam set must have 7 complete questions (5 MC with 1 correct option + 2 Essay with key)
    $incompleteSets = ExamSet::query()->withCount('questions')->get()->filter(fn ($set) => $set->questions_count !== 7);
    expect($incompleteSets)->toHaveCount(0);

    $emptyQuestions = Question::query()
        ->with(['options', 'essayAnswerKey'])
        ->get()
        ->filter(function (Question $question): bool {
            if (trim(strip_tags((string) $question->body)) === '' || trim(strip_tags((string) $question->explanation)) === '') {
                return true;
            }
            if ($question->type === QuestionType::MultipleChoice) {
                return $question->options->count() < 4 || $question->options->where('is_correct', true)->count() !== 1;
            }

            return $question->essayAnswerKey === null || trim((string) $question->essayAnswerKey->model_answer) === '' || empty($question->essayAnswerKey->keywords);
        });
    expect($emptyQuestions)->toHaveCount(0);

    // Subjects spanning SD-SMP must cover all 9 grades
    foreach (['pak', 'pendidikan-agama-katolik', 'pendidikan-agama-hindu', 'pendidikan-agama-buddha', 'pendidikan-agama-khonghucu', 'bahasa-daerah'] as $slug) {
        $gradeCount = ExamSet::query()
            ->whereHas('subject', fn ($q) => $q->where('slug', $slug))
            ->distinct('grade_id')
            ->count('grade_id');
        expect($gradeCount)->toBe(9);
    }

    // IPAS is SD Kelas 3-6 only: SMP and Kelas 1-2 must not be shown
    $this->get('/pelajaran/ipas')
        ->assertOk()
        ->assertSee('SD')
        ->assertDontSee('Tingkat SMP');

    $this->get('/pelajaran/ipas/sd')
        ->assertOk()
        ->assertSee('Kelas 3')
        ->assertSee('Kelas 6')
        ->assertDontSee('Kelas 1')
        ->assertDontSee('Kelas 2');

    // Sitemap must not contain invalid IPAS SMP URL
    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee('/pelajaran/ipas/sd/kelas-4')
        ->assertDontSee('/pelajaran/ipas/smp');
});
