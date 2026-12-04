<?php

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

function createSampleExamWithAttempt(bool $finished = true): array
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
        'finished_at' => $finished ? now() : null,
        'score' => $finished ? 100 : null,
        'total_points' => $finished ? 10 : 0,
        'earned_points' => $finished ? 10 : 0,
        'correct_count' => $finished ? 1 : 0,
        'wrong_count' => 0,
        'is_passed' => $finished ? true : null,
        'explanation_unlocked_at' => null,
    ]);

    return [$examSet, $attempt];
}

test('work page and result page render reusable affiliate modal with 15s countdown and metadata', function (): void {
    Setting::setValue('affiliate_gate_enabled', true);
    Setting::setValue('affiliate_countdown_seconds', 15);
    Setting::setValue('affiliate_show_count', 3);

    [$examSet, $unfinishedAttempt] = createSampleExamWithAttempt(finished: false);

    $link = AffiliateLink::factory()->create([
        'title' => 'Buku Sakti Matematika',
        'web_url' => 'https://shopee.co.id/buku-sakti',
        'image_path' => 'affiliates/promo-matematika.png',
        'is_active' => true,
    ]);

    // On work page: submit modal component is embedded with 15s countdown and no_unlock=1
    $this->get(route('attempt.work', $unfinishedAttempt))
        ->assertOk()
        ->assertSee('affiliate-submit-modal')
        ->assertSee('Buku Sakti Matematika')
        ->assertSee('Iklan/Afiliasi')
        ->assertSee('promo-matematika.png')
        ->assertSee('initialCountdown: 15', false)
        ->assertSee('Lewati &amp; Lihat Nilai', false)
        ->assertSee('no_unlock=1', false);

    // Clicking ad from submit modal logs click WITHOUT prematurely unlocking explanation
    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'])
        ->get(route('affiliate.go', ['affiliateLink' => $link, 'attempt' => $unfinishedAttempt->uuid, 'no_unlock' => 1]))
        ->assertRedirect('https://shopee.co.id/buku-sakti');

    expect($unfinishedAttempt->refresh()->explanation_unlocked_at)->toBeNull();
    expect(AffiliateClick::query()->where('affiliate_link_id', $link->id)->count())->toBe(1);
});

test('result page opens affiliate modal for Lihat Pembahasan and direct explanation URL redirects to modal when locked', function (): void {
    Setting::setValue('affiliate_gate_enabled', true);
    Setting::setValue('affiliate_countdown_seconds', 15);
    Setting::setValue('affiliate_show_count', 3);

    [$examSet, $attempt] = createSampleExamWithAttempt(finished: true);

    $link = AffiliateLink::factory()->create([
        'title' => 'Paket Pintar Belajar',
        'web_url' => 'https://shopee.co.id/paket-pintar',
        'is_active' => true,
    ]);

    // Visiting explanation directly before unlocking redirects back to result with ?buka_pembahasan=1
    $this->get(route('attempt.explanation', $attempt))
        ->assertRedirect(route('attempt.result', ['attempt' => $attempt, 'buka_pembahasan' => 1]));

    // Result page embeds the explanation affiliate modal with 15s countdown and unlock form
    $this->get(route('attempt.result', ['attempt' => $attempt, 'buka_pembahasan' => 1]))
        ->assertOk()
        ->assertSee('affiliate-explanation-modal')
        ->assertSee('Paket Pintar Belajar')
        ->assertSee('Lewati ke Pembahasan')
        ->assertSee('initialCountdown: 15', false);

    // Clicking "Lewati ke Pembahasan" after countdown posts to unlockExplanation and unlocks explanation
    $this->post(route('attempt.unlock', $attempt))
        ->assertRedirect(route('attempt.explanation', $attempt));

    expect($attempt->refresh()->explanation_unlocked_at)->not->toBeNull();

    $this->get(route('attempt.explanation', $attempt))
        ->assertOk()
        ->assertSee('Ini pembahasan lengkap yang terkunci.');
});

test('clicking affiliate link on finished attempt unlocks explanation and logs desktop click', function (): void {
    Setting::setValue('affiliate_gate_enabled', true);

    [$examSet, $attempt] = createSampleExamWithAttempt(finished: true);

    $link = AffiliateLink::factory()->create([
        'title' => 'Lampu Belajar Anak',
        'web_url' => 'https://www.tokopedia.com/lampu-belajar',
        'is_active' => true,
    ]);

    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'])
        ->get(route('affiliate.go', ['affiliateLink' => $link, 'attempt' => $attempt->uuid]))
        ->assertRedirect('https://www.tokopedia.com/lampu-belajar');

    expect($attempt->refresh()->explanation_unlocked_at)->not->toBeNull();
    expect(AffiliateClick::query()->where('affiliate_link_id', $link->id)->first())
        ->device->toBe('desktop')
        ->platform_os->toBe('other')
        ->attempt_id->toBe($attempt->id);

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

    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 Mobile'])
        ->get(route('affiliate.go', $link))
        ->assertOk()
        ->assertSee('shopeeid://reactPath?path=promo', false)
        ->assertSee('https://shopee.co.id/promo', false);

    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Mobile'])
        ->get(route('affiliate.go', $link))
        ->assertOk()
        ->assertSee('shopeeid://promo', false)
        ->assertSee('https://shopee.co.id/promo', false);

    expect(AffiliateClick::query()->where('platform_os', 'android')->count())->toBe(1)
        ->and(AffiliateClick::query()->where('platform_os', 'ios')->count())->toBe(1);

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
