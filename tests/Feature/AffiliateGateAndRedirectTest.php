<?php

use App\Filament\Resources\AffiliateLinks\Pages\CreateAffiliateLink;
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
use App\Models\User;
use App\Services\AffiliateMetaService;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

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
        'image_path' => 'images/affiliates/promo-matematika.png',
        'is_active' => true,
    ]);

    // On work page: submit modal component is embedded with 15s countdown and classic image-only body
    $this->get(route('attempt.work', $unfinishedAttempt))
        ->assertOk()
        ->assertSee('affiliate-submit-modal')
        ->assertSee('Buku Sakti Matematika')
        ->assertSee('Iklan/Afiliasi')
        ->assertSee('images/affiliates/promo-matematika.png')
        ->assertSee('initialCountdown: 15', false)
        ->assertSee('Lewati &amp; Lihat Nilai', false)
        ->assertSee('no_unlock=1', false)
        ->assertDontSee('REKOMENDASI BELAJAR')
        ->assertDontSee('Cek Sekarang')
        ->assertDontSee('Klik salah satu rekomendasi di atas');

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

test('affiliate meta service extracts og and twitter images safely and rejects private hosts', function (): void {
    Http::fake([
        'https://shop.example.com/produk' => Http::response(
            '<html><head><meta property="og:image" content="/assets/promo-og.jpg"></head><body></body></html>',
            200,
            ['Content-Type' => 'text/html']
        ),
        'https://shop.example.com/twitter' => Http::response(
            '<html><head><meta name="twitter:image" content="https://cdn.example.com/tw-banner.png"></head><body></body></html>',
            200,
            ['Content-Type' => 'text/html']
        ),
    ]);

    $service = app(AffiliateMetaService::class);

    expect($service->fetchOgImage('https://shop.example.com/produk'))
        ->toBe('https://shop.example.com/assets/promo-og.jpg')
        ->and($service->fetchOgImage('https://shop.example.com/twitter'))
        ->toBe('https://cdn.example.com/tw-banner.png')
        ->and($service->fetchOgImage('http://127.0.0.1/secret'))
        ->toBeNull()
        ->and($service->fetchOgImage('http://localhost/admin'))
        ->toBeNull();
});

test('affiliate link resolves uploaded or meta seo image and renders meta image in classic modal', function (): void {
    Setting::setValue('affiliate_gate_enabled', true);
    Setting::setValue('affiliate_countdown_seconds', 15);

    [$examSet, $unfinishedAttempt] = createSampleExamWithAttempt(finished: false);

    $metaOnly = AffiliateLink::factory()->create([
        'title' => 'Promo OG Shopee',
        'web_url' => 'https://shopee.co.id/promo-og',
        'image_path' => null,
        'meta_image_url' => 'https://cdn.example.com/meta-banner.jpg',
        'is_active' => true,
    ]);

    expect($metaOnly->resolveImageUrl())->toBe('https://cdn.example.com/meta-banner.jpg');

    $withPublicUpload = AffiliateLink::factory()->make([
        'image_path' => 'images/affiliates/promo-matematika.png',
        'meta_image_url' => 'https://cdn.example.com/ignored.jpg',
    ]);

    expect($withPublicUpload->resolveImageUrl())->toContain('images/affiliates/promo-matematika.png');

    $this->get(route('attempt.work', $unfinishedAttempt))
        ->assertOk()
        ->assertSee('https://cdn.example.com/meta-banner.jpg');
});

test('affiliate meta service fetches full metadata and filament form auto-fills fields when web_url changes', function (): void {
    Http::fake([
        'https://id.shp.ee/*' => Http::response(
            '<html><head>'
            .'<title>Fallback HTML Title</title>'
            .'<meta property="og:title" content="Buku Latihan SD &amp; SMP Terbaik">'
            .'<meta property="og:description" content="Latihan soal lengkap Kurikulum Merdeka untuk anak sekolah.">'
            .'<meta property="og:image" content="https://deo.shopeemobile.com/shopee/sample-og.jpg">'
            .'<meta property="al:android:url" content="shopeeid://product/123">'
            .'<meta property="al:ios:url" content="shopeeid://ios-product/123">'
            .'</head><body></body></html>',
            200,
            ['Content-Type' => 'text/html']
        ),
    ]);

    $service = app(AffiliateMetaService::class);
    $meta = $service->fetchMetadata('https://id.shp.ee/d2bf1tiq?fromSource=copy_link');

    expect($meta['title'])->toBe('Buku Latihan SD & SMP Terbaik')
        ->and($meta['description'])->toBe('Latihan soal lengkap Kurikulum Merdeka untuk anak sekolah.')
        ->and($meta['image_url'])->toBe('https://deo.shopeemobile.com/shopee/sample-og.jpg')
        ->and($meta['platform'])->toBe('shopee')
        ->and($meta['button_text'])->toBe('Lihat di Shopee')
        ->and($meta['android_url'])->toBe('shopeeid://product/123')
        ->and($meta['ios_url'])->toBe('shopeeid://ios-product/123');

    $admin = User::factory()->create();
    $this->actingAs($admin);

    Livewire::test(CreateAffiliateLink::class)
        ->fillForm([
            'web_url' => 'https://id.shp.ee/d2bf1tiq?fromSource=copy_link',
        ])
        ->assertSchemaStateSet([
            'title' => 'Buku Latihan SD & SMP Terbaik',
            'description' => 'Latihan soal lengkap Kurikulum Merdeka untuk anak sekolah.',
            'meta_image_url' => 'https://deo.shopeemobile.com/shopee/sample-og.jpg',
            'platform' => 'shopee',
            'button_text' => 'Lihat di Shopee',
            'android_url' => 'shopeeid://product/123',
            'ios_url' => 'shopeeid://ios-product/123',
        ]);
});

test('affiliate meta service falls back to microlink proxy, oembed, and url slug synthesis when blocked', function (): void {
    Http::fake([
        'https://protected.example.com/*' => Http::response('Just a moment...', 403),
        'https://www.tiktok.com/@guru/video/*' => Http::response('<html><body></body></html>', 200),
        'https://www.tiktok.com/oembed*' => Http::response([
            'title' => 'Trik Cepat Perkalian SD',
            'author_name' => 'Guru Matematika',
            'thumbnail_url' => 'https://p16-sign.tiktokcdn.com/thumb.jpg',
        ], 200),
        'https://shopee.co.id/Buku-Matematika-SD-Kurikulum-Merdeka-i.123.456*' => Http::response('Forbidden', 403),
        'https://api.microlink.io*' => function ($request) {
            $targetUrl = (string) ($request->data()['url'] ?? '');

            if (str_contains($targetUrl, 'protected.example.com')) {
                return Http::response([
                    'status' => 'success',
                    'data' => [
                        'url' => 'https://protected.example.com/promo-hebat',
                        'title' => 'Promo Cloudflare Terbaca',
                        'description' => 'Berhasil diambil via proxy publik.',
                        'image' => ['url' => 'https://cdn.example.com/proxy-og.png'],
                    ],
                ], 200);
            }

            return Http::response(['status' => 'fail'], 503);
        },
    ]);

    $service = app(AffiliateMetaService::class);

    $proxyMeta = $service->fetchMetadata('https://protected.example.com/promo-hebat');
    expect($proxyMeta['title'])->toBe('Promo Cloudflare Terbaca')
        ->and($proxyMeta['description'])->toBe('Berhasil diambil via proxy publik.')
        ->and($proxyMeta['image_url'])->toBe('https://cdn.example.com/proxy-og.png')
        ->and($proxyMeta['source'])->toBe('proxy');

    $tiktokMeta = $service->fetchMetadata('https://www.tiktok.com/@guru/video/12345');
    expect($tiktokMeta['title'])->toBe('Trik Cepat Perkalian SD')
        ->and($tiktokMeta['image_url'])->toBe('https://p16-sign.tiktokcdn.com/thumb.jpg')
        ->and($tiktokMeta['platform'])->toBe('tiktok')
        ->and($tiktokMeta['button_text'])->toBe('Cek di TikTok Shop')
        ->and($tiktokMeta['source'])->toBe('oembed');

    $slugMeta = $service->fetchMetadata('https://shopee.co.id/Buku-Matematika-SD-Kurikulum-Merdeka-i.123.456');
    expect($slugMeta['title'])->toBe('Buku Matematika Sd Kurikulum Merdeka')
        ->and($slugMeta['platform'])->toBe('shopee')
        ->and($slugMeta['button_text'])->toBe('Lihat di Shopee')
        ->and($slugMeta['source'])->toBe('fallback');
});
