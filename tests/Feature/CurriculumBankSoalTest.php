<?php

use App\Models\ExamSet;
use App\Models\Question;
use App\Models\Subject;
use Database\Seeders\CurriculumSeeder;

test('curriculum seeder populates 20 subjects, bank soal, and filters empty levels or grades cleanly', function (): void {
    $this->seed(CurriculumSeeder::class);

    expect(Subject::query()->count())->toBe(20)
        ->and(ExamSet::query()->published()->count())->toBeGreaterThanOrEqual(100)
        ->and(Question::query()->count())->toBeGreaterThanOrEqual(700);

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
