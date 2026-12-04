<?php

use App\Models\AffiliateLink;
use App\Models\Attempt;
use App\Models\ExamSet;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Subject;
use App\Services\AffiliateSelector;
use Illuminate\Support\Facades\Cache;

test('anonymous visitor can browse home, level, grade, exam set, start, submit, and view score', function (): void {
    $subject = Subject::factory()->create(['name' => 'Matematika', 'slug' => 'matematika']);
    $level = Level::factory()->create(['name' => 'SD', 'slug' => 'sd']);
    $grade = Grade::factory()->create(['level_id' => $level->id, 'name' => 'Kelas 4', 'slug' => 'kelas-4', 'number' => 4]);

    $examSet = ExamSet::factory()->create([
        'subject_id' => $subject->id,
        'grade_id' => $grade->id,
        'title' => 'Pecahan Seru',
        'slug' => 'pecahan-seru',
        'pass_score' => 70,
        'is_published' => true,
    ]);

    $unpublished = ExamSet::factory()->create([
        'subject_id' => $subject->id,
        'grade_id' => $grade->id,
        'title' => 'Draft Rahasia',
        'slug' => 'draft-rahasia',
        'is_published' => false,
    ]);

    $q1 = Question::factory()->create([
        'exam_set_id' => $examSet->id,
        'body' => '<p>Berapa 2 + 2?</p>',
        'explanation' => '<p>Pembahasan rahasia: 2 + 2 = 4</p>',
        'points' => 10,
    ]);
    $rightOpt = QuestionOption::factory()->create(['question_id' => $q1->id, 'label' => 'A', 'body' => '4', 'is_correct' => true]);
    QuestionOption::factory()->create(['question_id' => $q1->id, 'label' => 'B', 'body' => '5', 'is_correct' => false]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Matematika')
        ->assertSee('<svg', false)
        ->assertDontSee('<x-dynamic-component', false)
        ->assertDontSee('fonts.googleapis.com')
        ->assertDontSee('fonts.gstatic.com')
        ->assertDontSee('—')
        ->assertDontSee('→');

    $this->get("/pelajaran/{$subject->slug}")
        ->assertOk()
        ->assertSee('SD');

    $this->get("/pelajaran/{$subject->slug}/{$level->slug}")
        ->assertOk()
        ->assertSee('Kelas 4');

    $this->get("/pelajaran/{$subject->slug}/{$level->slug}/{$grade->slug}")
        ->assertOk()
        ->assertSee('Pecahan Seru')
        ->assertDontSee('Draft Rahasia');

    $this->get("/soal/{$unpublished->slug}")->assertNotFound();

    $this->get("/soal/{$examSet->slug}")
        ->assertOk()
        ->assertSee('Pecahan Seru');

    $startResponse = $this->post("/soal/{$examSet->slug}/mulai", [
        'participant_name' => 'Budi',
    ]);

    $attempt = Attempt::query()->firstOrFail();
    $startResponse->assertRedirect(route('attempt.work', $attempt));

    // Work page must NOT leak explanation or is_correct
    $this->get(route('attempt.work', $attempt))
        ->assertOk()
        ->assertSee('Berapa 2 + 2?')
        ->assertDontSee('Pembahasan rahasia')
        ->assertDontSee('is_correct');

    $submitResponse = $this->post(route('attempt.submit', $attempt), [
        'answers' => [
            $q1->id => $rightOpt->id,
        ],
    ]);

    $submitResponse->assertRedirect(route('attempt.result', $attempt));

    $attempt->refresh();
    expect($attempt->score)->toBe(100.0)
        ->and($attempt->is_passed)->toBeTrue();

    $this->get(route('attempt.result', $attempt))
        ->assertOk()
        ->assertSee('100')
        ->assertSee('Lulus')
        ->assertSee('Lihat Pembahasan');

    // Second submission must not overwrite the original attempt
    $this->post(route('attempt.submit', $attempt), ['answers' => []])
        ->assertRedirect(route('attempt.result', $attempt));

    expect($attempt->refresh()->score)->toBe(100.0);
});

test('home page and affiliate selector survive consecutive hits with database cache store', function (): void {
    config()->set('cache.default', 'database');
    Cache::setDefaultDriver('database');
    Cache::flush();

    $subject = Subject::factory()->create(['name' => 'Matematika', 'slug' => 'matematika']);
    $level = Level::factory()->create(['name' => 'SD', 'slug' => 'sd']);
    $grade = Grade::factory()->create(['level_id' => $level->id, 'name' => 'Kelas 4', 'slug' => 'kelas-4', 'number' => 4]);
    $examSet = ExamSet::factory()->create(['subject_id' => $subject->id, 'grade_id' => $grade->id, 'is_published' => true]);
    $link = AffiliateLink::factory()->create(['title' => 'Promo DB Cache', 'is_active' => true]);
    $link->targets()->create(['grade_id' => $grade->id, 'subject_id' => $subject->id]);

    // First hit populates database cache, second hit unserializes from database cache
    $this->get('/')->assertOk()->assertSee('Matematika');
    $this->get('/')->assertOk()->assertSee('Matematika');

    $selector = app(AffiliateSelector::class);
    expect($selector->selectForExamSet($examSet, 3)->pluck('title')->all())->toBe(['Promo DB Cache']);
    expect($selector->selectForExamSet($examSet, 3)->pluck('title')->all())->toBe(['Promo DB Cache']);
});
