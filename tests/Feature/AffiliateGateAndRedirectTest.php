<?php

use App\Enums\AffiliateUnlockMode;
use App\Models\AffiliateClick;
use App\Models\AffiliateLink;
use App\Models\Attempt;
use App\Models\ExamSet;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Setting;
use App\Models\Subject;

function createFinishedAttempt(): array
{
    $subject = Subject::factory()->create();
    $level = Level::factory()->create();
    $grade = Grade::factory()->create(['level_id' => $level->id]);
    $examSet = ExamSet::factory()->create(['subject_id' => $subject->id, 'grade_id' => $grade->id]);
    $question = Question::factory()->create([
        'exam_set_id' => $examSet->id,
        'explanation' => '<p>Ini pembahasan lengkap yang terkunci.</p>',
    ]);
    QuestionOption::factory()->create(['question_id' => $question->id, 'label' => 'A', 'is_correct' => true]);

    $attempt = Attempt::factory()->create([
        'exam_set_id' => $examSet->id,
        'finished_at' => now(),
        'score' => 100,
        'total_points' => 10,
        'earned_points' => 10,
        'correct_count' => 1,
        'wrong_count' => 0,
        'is_passed' => true,
        'explanation_unlocked_at' => null,
    ]);

    return [$examSet, $attempt];
}

test('affiliate gate blocks explanation until visitor clicks an affiliate link in after_click mode', function (): void {
    Setting::setValue('affiliate_gate_enabled', true);
    Setting::setValue('affiliate_unlock_mode', AffiliateUnlockMode::AfterClick->value);
    Setting::setValue('affiliate_show_count', 3);

    [$examSet, $attempt] = createFinishedAttempt();

    $link = AffiliateLink::factory()->create([
        'title' => 'Buku Sakti Matematika',
        'web_url' => 'https://shopee.co.id/buku-sakti',
        'is_active' => true,
    ]);

    // Before clicking: sees gate, not explanation
    $this->get(route('attempt.explanation', $attempt))
        ->assertOk()
        ->assertSee('Buku Sakti Matematika')
        ->assertSee('Iklan/Afiliasi')
        ->assertDontSee('Ini pembahasan lengkap yang terkunci.');

    // Direct POST unlock cannot bypass after_click mode
    $this->post(route('attempt.unlock', $attempt))
        ->assertRedirect(route('attempt.explanation', $attempt));
    expect($attempt->refresh()->explanation_unlocked_at)->toBeNull();

    // Clicking /go/{link}?attempt={uuid} on desktop logs click, unlocks attempt, and redirects
    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'])
        ->get(route('affiliate.go', ['affiliateLink' => $link, 'attempt' => $attempt->uuid]))
        ->assertRedirect('https://shopee.co.id/buku-sakti');

    expect($attempt->refresh()->explanation_unlocked_at)->not->toBeNull();
    expect(AffiliateClick::query()->where('affiliate_link_id', $link->id)->first())
        ->device->toBe('desktop')
        ->platform_os->toBe('other')
        ->attempt_id->toBe($attempt->id);

    // After clicking: explanation is accessible
    $this->get(route('attempt.explanation', $attempt))
        ->assertOk()
        ->assertSee('Ini pembahasan lengkap yang terkunci.');
});

test('after_countdown mode allows unlocking explanation via unlock endpoint', function (): void {
    Setting::setValue('affiliate_gate_enabled', true);
    Setting::setValue('affiliate_unlock_mode', AffiliateUnlockMode::AfterCountdown->value);
    Setting::setValue('affiliate_countdown_seconds', 5);

    [$examSet, $attempt] = createFinishedAttempt();

    $this->get(route('attempt.explanation', $attempt))
        ->assertOk()
        ->assertSee('Tunggu')
        ->assertDontSee('Ini pembahasan lengkap yang terkunci.');

    $this->post(route('attempt.unlock', $attempt))
        ->assertRedirect(route('attempt.explanation', $attempt));

    expect($attempt->refresh()->explanation_unlocked_at)->not->toBeNull();

    $this->get(route('attempt.explanation', $attempt))
        ->assertOk()
        ->assertSee('Ini pembahasan lengkap yang terkunci.');
});

test('mobile device detection on /go renders deep link interstitial with fallback for android and ios', function (): void {
    Setting::setValue('affiliate_fallback_timeout_ms', 1500);

    $link = AffiliateLink::factory()->create([
        'title' => 'Promo Aplikasi Belajar',
        'web_url' => 'https://shopee.co.id/promo',
        'android_url' => 'shopeeid://reactPath?path=promo',
        'ios_url' => 'shopeeid://promo',
        'is_active' => true,
    ]);

    // Android with android_url -> interstitial
    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 Mobile'])
        ->get(route('affiliate.go', $link))
        ->assertOk()
        ->assertSee('shopeeid://reactPath?path=promo', false)
        ->assertSee('https://shopee.co.id/promo', false);

    // iOS with ios_url -> interstitial
    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Mobile'])
        ->get(route('affiliate.go', $link))
        ->assertOk()
        ->assertSee('shopeeid://promo', false)
        ->assertSee('https://shopee.co.id/promo', false);

    expect(AffiliateClick::query()->where('platform_os', 'android')->count())->toBe(1)
        ->and(AffiliateClick::query()->where('platform_os', 'ios')->count())->toBe(1);

    // Mobile without deep link -> direct redirect to web_url
    $webOnly = AffiliateLink::factory()->create([
        'web_url' => 'https://www.tokopedia.com/promo',
        'android_url' => null,
        'ios_url' => null,
        'is_active' => true,
    ]);

    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Linux; Android 13) Mobile'])
        ->get(route('affiliate.go', $webOnly))
        ->assertRedirect('https://www.tokopedia.com/promo');
});
