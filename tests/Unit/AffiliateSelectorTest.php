<?php

use App\Models\AffiliateLink;
use App\Models\ExamSet;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Subject;
use App\Services\AffiliateSelector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('affiliate selector respects active status, schedule, max_display, priority, and target specificity', function (): void {
    Cache::flush();

    $sd = Level::factory()->create(['name' => 'SD', 'slug' => 'sd']);
    $smp = Level::factory()->create(['name' => 'SMP', 'slug' => 'smp']);
    $kelas4 = Grade::factory()->create(['level_id' => $sd->id, 'name' => 'Kelas 4', 'slug' => 'kelas-4', 'number' => 4]);
    $math = Subject::factory()->create(['name' => 'Matematika', 'slug' => 'matematika']);
    $ipa = Subject::factory()->create(['name' => 'IPA', 'slug' => 'ipa']);

    $examSet = ExamSet::factory()->create([
        'subject_id' => $math->id,
        'grade_id' => $kelas4->id,
    ]);

    // Inactive -> excluded
    AffiliateLink::factory()->create(['title' => 'Inactive', 'is_active' => false, 'priority' => 999]);

    // Expired -> excluded
    AffiliateLink::factory()->create([
        'title' => 'Expired',
        'is_active' => true,
        'ends_at' => now()->subMinute(),
        'priority' => 999,
    ]);

    // Future -> excluded
    AffiliateLink::factory()->create([
        'title' => 'Future',
        'is_active' => true,
        'starts_at' => now()->addHour(),
        'priority' => 999,
    ]);

    // Max display reached -> excluded
    AffiliateLink::factory()->create([
        'title' => 'Maxed',
        'is_active' => true,
        'max_display' => 5,
        'display_count' => 5,
        'priority' => 999,
    ]);

    // Wrong target (SMP / IPA) -> excluded
    $wrongTarget = AffiliateLink::factory()->create(['title' => 'Wrong Target', 'priority' => 500]);
    $wrongTarget->targets()->create(['level_id' => $smp->id, 'subject_id' => $ipa->id]);

    // Priority 50, general (no targets)
    $general = AffiliateLink::factory()->create(['title' => 'General 50', 'priority' => 50, 'sort_order' => 1]);

    // Priority 50, level SD
    $levelTarget = AffiliateLink::factory()->create(['title' => 'Level SD 50', 'priority' => 50, 'sort_order' => 2]);
    $levelTarget->targets()->create(['level_id' => $sd->id]);

    // Priority 50, grade Kelas 4 (highest specificity among priority 50)
    $gradeTarget = AffiliateLink::factory()->create(['title' => 'Grade 4 50', 'priority' => 50, 'sort_order' => 3]);
    $gradeTarget->targets()->create(['grade_id' => $kelas4->id]);

    // Priority 100, general (highest priority wins over priority 50)
    $topPriority = AffiliateLink::factory()->create(['title' => 'Top 100', 'priority' => 100, 'sort_order' => 5]);

    $selected = app(AffiliateSelector::class)->selectForExamSet($examSet, 4);

    expect($selected->pluck('title')->all())->toBe([
        'Top 100',
        'Grade 4 50',
        'Level SD 50',
        'General 50',
    ]);
});
