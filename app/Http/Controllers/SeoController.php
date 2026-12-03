<?php

namespace App\Http\Controllers;

use App\Models\ExamSet;
use App\Models\Level;
use App\Models\Subject;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0'],
        ];

        $subjects = Subject::query()->active()->ordered()->get();
        $levels = Level::query()->active()->ordered()->with(['grades' => fn ($q) => $q->active()->ordered()])->get();

        foreach ($subjects as $subject) {
            $urls[] = [
                'loc' => route('catalog.levels', $subject),
                'priority' => '0.8',
            ];

            foreach ($levels as $level) {
                $urls[] = [
                    'loc' => route('catalog.grades', [$subject, $level]),
                    'priority' => '0.7',
                ];

                foreach ($level->grades as $grade) {
                    $urls[] = [
                        'loc' => route('catalog.exam-sets', [$subject, $level, $grade]),
                        'priority' => '0.7',
                    ];
                }
            }
        }

        $examSets = ExamSet::query()->published()->select(['slug', 'updated_at'])->get();
        foreach ($examSets as $examSet) {
            $urls[] = [
                'loc' => route('exam.intro', $examSet),
                'lastmod' => $examSet->updated_at?->toAtomString(),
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
        $content = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /kerjakan',
            'Disallow: /hasil',
            'Disallow: /go',
            "Sitemap: {$sitemapUrl}",
            '',
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
