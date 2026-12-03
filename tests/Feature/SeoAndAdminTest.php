<?php

use App\Models\ExamSet;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Subject;
use App\Models\User;

test('seo sitemap and robots endpoints work properly', function (): void {
    $subject = Subject::factory()->create(['slug' => 'matematika', 'is_active' => true]);
    $level = Level::factory()->create(['slug' => 'sd', 'is_active' => true]);
    $grade = Grade::factory()->create(['level_id' => $level->id, 'slug' => 'kelas-4', 'is_active' => true]);
    ExamSet::factory()->create(['subject_id' => $subject->id, 'grade_id' => $grade->id, 'slug' => 'paket-uji', 'is_published' => true]);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('matematika')
        ->assertSee('paket-uji');

    $this->get('/robots.txt')
        ->assertOk()
        ->assertSee('Disallow: /admin')
        ->assertSee('Disallow: /kerjakan')
        ->assertSee('Sitemap:');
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
