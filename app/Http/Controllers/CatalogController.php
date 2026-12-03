<?php

namespace App\Http\Controllers;

use App\Models\ExamSet;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function home(): View
    {
        $cachedData = Cache::remember('sampein.subjects.active', now()->addMinutes(30), function (): array {
            $subjects = Subject::query()
                ->active()
                ->ordered()
                ->withCount(['examSets as published_exam_sets_count' => fn ($q) => $q->published()])
                ->get()
                ->map(fn (Subject $subject): array => [
                    'id' => $subject->id,
                    'name' => $subject->name,
                    'slug' => $subject->slug,
                    'icon' => $subject->icon,
                    'color' => $subject->color,
                    'description' => $subject->description,
                    'sort_order' => $subject->sort_order,
                    'is_active' => $subject->is_active,
                    'published_exam_sets_count' => (int) $subject->published_exam_sets_count,
                ])
                ->all();

            $totalPublishedExamSets = ExamSet::query()->published()->count();
            $totalPublishedQuestions = Question::query()
                ->whereHas('examSet', fn ($q) => $q->published())
                ->count();
            $latestUpdated = ExamSet::query()->published()->max('updated_at');

            return [
                'subjects' => $subjects,
                'total_exam_sets' => $totalPublishedExamSets,
                'total_questions' => $totalPublishedQuestions,
                'latest_updated_at' => $latestUpdated ? now()->parse($latestUpdated)->toIso8601String() : null,
            ];
        });

        $subjects = Subject::hydrate($cachedData['subjects'] ?? []);

        return view('pages.home', [
            'subjects' => $subjects,
            'totalExamSets' => (int) ($cachedData['total_exam_sets'] ?? 0),
            'totalQuestions' => (int) ($cachedData['total_questions'] ?? 0),
            'latestUpdatedAt' => $cachedData['latest_updated_at'] ?? null,
        ]);
    }

    public function levels(Subject $subject): View
    {
        abort_unless($subject->is_active, 404);

        $levels = Level::query()
            ->active()
            ->ordered()
            ->whereHas('examSets', function ($query) use ($subject): void {
                $query->where('exam_sets.subject_id', $subject->id)
                    ->where('exam_sets.is_published', true);
            })
            ->withCount(['examSets as published_exam_sets_count' => function ($query) use ($subject): void {
                $query->where('exam_sets.subject_id', $subject->id)
                    ->where('exam_sets.is_published', true);
            }])
            ->get();

        return view('pages.levels', [
            'subject' => $subject,
            'levels' => $levels,
        ]);
    }

    public function grades(Subject $subject, Level $level): View
    {
        abort_unless($subject->is_active && $level->is_active, 404);

        $grades = $level->grades()
            ->active()
            ->ordered()
            ->whereHas('examSets', function ($query) use ($subject): void {
                $query->where('subject_id', $subject->id)
                    ->where('is_published', true);
            })
            ->withCount(['examSets as published_exam_sets_count' => function ($query) use ($subject): void {
                $query->where('subject_id', $subject->id)
                    ->where('is_published', true);
            }])
            ->get();

        return view('pages.grades', [
            'subject' => $subject,
            'level' => $level,
            'grades' => $grades,
        ]);
    }

    public function examSets(Subject $subject, Level $level, Grade $grade): View
    {
        abort_unless(
            $subject->is_active
            && $level->is_active
            && $grade->is_active
            && $grade->level_id === $level->id,
            404
        );

        $examSets = ExamSet::query()
            ->published()
            ->where('subject_id', $subject->id)
            ->where('grade_id', $grade->id)
            ->ordered()
            ->withCount('questions')
            ->get();

        return view('pages.exam-sets', [
            'subject' => $subject,
            'level' => $level,
            'grade' => $grade,
            'examSets' => $examSets,
        ]);
    }
}
