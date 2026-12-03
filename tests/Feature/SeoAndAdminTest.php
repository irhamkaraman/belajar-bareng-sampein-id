<?php

use App\Models\ExamSet;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Subject;
use App\Models\User;

test('seo sitemap, robots, llms.txt, and structured data work properly', function (): void {
    $subject = Subject::factory()->create(['name' => 'Matematika', 'slug' => 'matematika', 'is_active' => true]);
    $level = Level::factory()->create(['name' => 'SD', 'slug' => 'sd', 'is_active' => true]);
    $grade = Grade::factory()->create(['level_id' => $level->id, 'name' => 'Kelas 4', 'slug' => 'kelas-4', 'is_active' => true]);
    $examSet = ExamSet::factory()->create([
        'subject_id' => $subject->id,
        'grade_id' => $grade->id,
        'title' => 'Paket Uji SEO',
        'slug' => 'paket-uji',
        'is_published' => true,
    ]);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<lastmod>', false)
        ->assertSee('matematika')
        ->assertSee('paket-uji');

    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('User-agent: GPTBot')
        ->assertSee('User-agent: OAI-SearchBot')
        ->assertSee('User-agent: ClaudeBot')
        ->assertSee('User-agent: PerplexityBot')
        ->assertSee('Disallow: /admin')
        ->assertSee('Disallow: /kerjakan')
        ->assertSee('Sitemap:');

    $this->get('/llms.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('Sampein')
        ->assertSee('Matematika')
        ->assertSee('Paket Uji SEO');

    $this->get('/llms-full.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('Struktur Tingkatan & Kelas', false)
        ->assertSee('Paket Uji SEO');

    $this->get('/')
        ->assertOk()
        ->assertSee('<link rel="canonical"', false)
        ->assertSee('index, follow', false)
        ->assertSee('og-sampein.png', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('EducationalOrganization', false)
        ->assertSee('ItemList', false)
        ->assertSee('Apa Itu Sampein');

    $this->get(route('exam.intro', $examSet))
        ->assertOk()
        ->assertSee('BreadcrumbList', false)
        ->assertSee('"@type":"Quiz"', false)
        ->assertSee('Informasi Latihan Paket Uji SEO');
});

test('admin panel redirects guests with noindex header and loads resources for authenticated admin', function (): void {
    $guestResponse = $this->get('/admin');
    $guestResponse->assertRedirect('/admin/login');
    expect($guestResponse->headers->get('X-Robots-Tag'))->toContain('noindex');

    $admin = User::factory()->create();
    $this->actingAs($admin);

    $this->get('/admin')->assertOk();
    $this->get('/admin/subjects')->assertOk();
    $this->get('/admin/levels')->assertOk();
    $this->get('/admin/grades')->assertOk();
    $this->get('/admin/exam-sets')->assertOk();
    $this->get('/admin/affiliate-links')->assertOk();
    $this->get('/admin/attempts')->assertOk();
    $this->get('/admin/settings')->assertOk();
});
