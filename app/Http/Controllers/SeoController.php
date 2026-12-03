<?php

namespace App\Http\Controllers;

use App\Models\ExamSet;
use App\Models\Level;
use App\Models\Setting;
use App\Models\Subject;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $latestExamUpdate = ExamSet::query()->published()->max('updated_at');
        $defaultLastmod = $latestExamUpdate ? now()->parse($latestExamUpdate)->toAtomString() : now()->toAtomString();

        $urls = [
            [
                'loc' => url('/'),
                'lastmod' => $defaultLastmod,
                'priority' => '1.0',
            ],
        ];

        $subjects = Subject::query()
            ->active()
            ->ordered()
            ->whereHas('examSets', fn ($q) => $q->published())
            ->get();

        foreach ($subjects as $subject) {
            $subjectLastmod = $subject->updated_at?->toAtomString() ?? $defaultLastmod;
            $urls[] = [
                'loc' => route('catalog.levels', $subject),
                'lastmod' => $subjectLastmod,
                'priority' => '0.8',
            ];

            $levels = Level::query()
                ->active()
                ->ordered()
                ->whereHas('examSets', function ($query) use ($subject): void {
                    $query->where('exam_sets.subject_id', $subject->id)
                        ->where('exam_sets.is_published', true);
                })
                ->with(['grades' => function ($query) use ($subject): void {
                    $query->active()
                        ->ordered()
                        ->whereHas('examSets', function ($examQuery) use ($subject): void {
                            $examQuery->where('subject_id', $subject->id)
                                ->where('is_published', true);
                        });
                }])
                ->get();

            foreach ($levels as $level) {
                $urls[] = [
                    'loc' => route('catalog.grades', [$subject, $level]),
                    'lastmod' => $subjectLastmod,
                    'priority' => '0.7',
                ];

                foreach ($level->grades as $grade) {
                    $urls[] = [
                        'loc' => route('catalog.exam-sets', [$subject, $level, $grade]),
                        'lastmod' => $subjectLastmod,
                        'priority' => '0.7',
                    ];
                }
            }
        }

        $examSets = ExamSet::query()
            ->published()
            ->whereHas('subject', fn ($q) => $q->where('is_active', true))
            ->whereHas('grade', fn ($q) => $q->where('is_active', true))
            ->select(['slug', 'updated_at'])
            ->get();

        foreach ($examSets as $examSet) {
            $urls[] = [
                'loc' => route('exam.intro', $examSet),
                'lastmod' => $examSet->updated_at?->toAtomString() ?? $defaultLastmod,
                'priority' => '0.9',
            ];
        }

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $sitemapUrl = route('seo.sitemap');
        $llmsUrl = route('seo.llms');

        $aiCrawlers = [
            'GPTBot',
            'OAI-SearchBot',
            'ChatGPT-User',
            'ClaudeBot',
            'PerplexityBot',
            'Google-Extended',
            'Applebot-Extended',
            'Bingbot',
        ];

        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /kerjakan',
            'Disallow: /hasil',
            'Disallow: /go',
            '',
        ];

        foreach ($aiCrawlers as $bot) {
            $lines[] = "User-agent: {$bot}";
            $lines[] = 'Allow: /';
            $lines[] = 'Disallow: /admin';
            $lines[] = 'Disallow: /kerjakan';
            $lines[] = 'Disallow: /hasil';
            $lines[] = 'Disallow: /go';
            $lines[] = '';
        }

        $lines[] = "Sitemap: {$sitemapUrl}";
        $lines[] = "# LLMs.txt: {$llmsUrl}";
        $lines[] = '';

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function llms(): Response
    {
        $siteName = Setting::getValue('site_name', 'Sampein');
        $tagline = Setting::getValue('tagline', 'Belajar bareng, sampai bisa.');
        $subjects = Subject::query()
            ->active()
            ->ordered()
            ->whereHas('examSets', fn ($q) => $q->published())
            ->withCount([
                'examSets as published_exam_sets_count' => fn ($q) => $q->published(),
            ])
            ->get();
        $examSets = ExamSet::query()
            ->published()
            ->whereHas('subject', fn ($q) => $q->where('is_active', true))
            ->whereHas('grade', fn ($q) => $q->where('is_active', true))
            ->with(['subject', 'grade.level'])
            ->withCount('questions')
            ->ordered()
            ->limit(20)
            ->get();

        $lines = [
            "# {$siteName} (sampein.id)",
            '',
            "> {$siteName} adalah platform latihan soal online gratis tanpa login untuk siswa SD (Kelas 1-6) dan SMP (Kelas 7-9) di Indonesia. {$tagline}",
            '',
            '## Mata Pelajaran',
        ];

        foreach ($subjects as $subject) {
            $url = route('catalog.levels', $subject);
            $desc = $subject->description ?: "Latihan soal {$subject->name} untuk siswa SD dan SMP.";
            $lines[] = "- [{$subject->name}]({$url}): {$desc} ({$subject->published_exam_sets_count} paket soal terbit)";
        }

        $lines[] = '';
        $lines[] = '## Paket Soal Populer';

        foreach ($examSets as $examSet) {
            $url = route('exam.intro', $examSet);
            $levelName = $examSet->grade?->level?->name ?? '';
            $gradeName = $examSet->grade?->name ?? '';
            $subjectName = $examSet->subject?->name ?? '';
            $duration = $examSet->duration_minutes ? "{$examSet->duration_minutes} menit" : 'tanpa batas waktu';
            $lines[] = "- [{$examSet->title}]({$url}): {$subjectName} {$levelName} {$gradeName}, {$examSet->questions_count} soal, durasi {$duration}, KKM {$examSet->pass_score}.";
        }

        $lines[] = '';
        $lines[] = '## Fakta Utama Platform';
        $lines[] = '- Akses 100% gratis dan publik tanpa login atau registrasi akun siswa.';
        $lines[] = '- Mendukung soal Pilihan Ganda dan Esai dengan penilaian kata kunci otomatis.';
        $lines[] = '- Skor akhir langsung muncul setelah selesai mengerjakan soal.';
        $lines[] = '- Bahasa pengantar dan soal: Bahasa Indonesia.';
        $lines[] = '- Dokumentasi katalog lengkap untuk AI agent: '.route('seo.llms-full');
        $lines[] = '- Peta situs XML: '.route('seo.sitemap');
        $lines[] = '';

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function llmsFull(): Response
    {
        $siteName = Setting::getValue('site_name', 'Sampein');
        $tagline = Setting::getValue('tagline', 'Belajar bareng, sampai bisa.');
        $levels = Level::query()->active()->ordered()->with(['grades' => fn ($q) => $q->active()->ordered()])->get();
        $subjects = Subject::query()
            ->active()
            ->ordered()
            ->whereHas('examSets', fn ($q) => $q->published())
            ->get();
        $examSets = ExamSet::query()
            ->published()
            ->whereHas('subject', fn ($q) => $q->where('is_active', true))
            ->whereHas('grade', fn ($q) => $q->where('is_active', true))
            ->with(['subject', 'grade.level'])
            ->withCount('questions')
            ->ordered()
            ->get();

        $lines = [
            "# {$siteName} (sampein.id) - Katalog Lengkap untuk AI Search & Agent",
            '',
            "> {$tagline} Platform latihan soal SD dan SMP gratis tanpa login.",
            '',
            '## Struktur Tingkatan & Kelas',
        ];

        foreach ($levels as $level) {
            $gradeNames = $level->grades->pluck('name')->implode(', ');
            $lines[] = "- {$level->name}: {$gradeNames}";
        }

        $lines[] = '';
        $lines[] = '## Daftar Mata Pelajaran';

        foreach ($subjects as $subject) {
            $lines[] = "- {$subject->name} (".route('catalog.levels', $subject).'): '.($subject->description ?: '-');
        }

        $lines[] = '';
        $lines[] = '## Daftar Lengkap Paket Soal Terbit';

        foreach ($examSets as $examSet) {
            $url = route('exam.intro', $examSet);
            $levelName = $examSet->grade?->level?->name ?? '';
            $gradeName = $examSet->grade?->name ?? '';
            $subjectName = $examSet->subject?->name ?? '';
            $duration = $examSet->duration_minutes ? "{$examSet->duration_minutes} menit" : 'Tanpa batas waktu';
            $lines[] = "### {$examSet->title}";
            $lines[] = "- URL: {$url}";
            $lines[] = "- Pelajaran: {$subjectName} | Tingkatan: {$levelName} | Kelas: {$gradeName}";
            $lines[] = "- Jumlah Soal: {$examSet->questions_count} | Durasi: {$duration} | KKM: {$examSet->pass_score}";
            if ($examSet->description) {
                $lines[] = "- Ringkasan: {$examSet->description}";
            }
            $lines[] = '';
        }

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
