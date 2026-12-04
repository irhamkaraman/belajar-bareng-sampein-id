<?php

namespace App\Services;

use App\Enums\AffiliatePlatform;
use App\Models\AffiliateLink;
use App\Models\AffiliateLinkTarget;
use App\Models\ExamSet;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class AffiliateSelector
{
    /**
     * Select top matching affiliate links for a given ExamSet, ordered by:
     * 1. priority DESC
     * 2. specificity DESC (grade > level > subject > general)
     * 3. sort_order ASC
     *
     * @return Collection<int, AffiliateLink>
     */
    public function selectForExamSet(ExamSet $examSet, int $limit = 3): Collection
    {
        $examSet->loadMissing('grade.level', 'subject');

        $subjectId = $examSet->subject_id;
        $gradeId = $examSet->grade_id;
        $levelId = $examSet->grade?->level_id;

        $cachedRows = Cache::remember(
            'sampein.affiliate_links.active',
            now()->addMinutes(10),
            function (): array {
                return AffiliateLink::query()
                    ->with('targets')
                    ->where('is_active', true)
                    ->get()
                    ->map(fn (AffiliateLink $link): array => [
                        'id' => $link->id,
                        'title' => $link->title,
                        'platform' => $link->platform instanceof AffiliatePlatform
                            ? $link->platform->value
                            : (string) $link->platform,
                        'description' => $link->description,
                        'image_path' => $link->image_path,
                        'meta_image_url' => $link->meta_image_url,
                        'button_text' => $link->button_text,
                        'web_url' => $link->web_url,
                        'android_url' => $link->android_url,
                        'ios_url' => $link->ios_url,
                        'priority' => (int) $link->priority,
                        'sort_order' => (int) $link->sort_order,
                        'is_active' => (bool) $link->is_active,
                        'starts_at' => $link->starts_at?->toIso8601String(),
                        'ends_at' => $link->ends_at?->toIso8601String(),
                        'max_display' => $link->max_display,
                        'display_count' => (int) $link->display_count,
                        'targets' => $link->targets->map(fn (AffiliateLinkTarget $target): array => [
                            'id' => $target->id,
                            'affiliate_link_id' => $target->affiliate_link_id,
                            'level_id' => $target->level_id,
                            'grade_id' => $target->grade_id,
                            'subject_id' => $target->subject_id,
                        ])->all(),
                    ])
                    ->all();
            }
        );

        $candidates = collect($cachedRows)->map(function (array $row): AffiliateLink {
            $link = AffiliateLink::hydrate([Arr::except($row, ['targets'])])->first();
            $link->setRelation('targets', AffiliateLinkTarget::hydrate($row['targets'] ?? []));

            return $link;
        });

        $now = now();

        $matched = $candidates
            ->filter(function (AffiliateLink $link) use ($now): bool {
                if (! $link->is_active) {
                    return false;
                }
                if ($link->starts_at !== null && $link->starts_at->gt($now)) {
                    return false;
                }
                if ($link->ends_at !== null && $link->ends_at->lt($now)) {
                    return false;
                }
                if ($link->max_display !== null && $link->display_count >= $link->max_display) {
                    return false;
                }

                return true;
            })
            ->map(function (AffiliateLink $link) use ($levelId, $gradeId, $subjectId): ?array {
                $specificity = $this->calculateSpecificity($link->targets, $levelId, $gradeId, $subjectId);

                if ($specificity === null) {
                    return null;
                }

                return [
                    'link' => $link,
                    'specificity' => $specificity,
                ];
            })
            ->filter()
            ->sort(function (array $a, array $b): int {
                /** @var AffiliateLink $linkA */
                $linkA = $a['link'];
                /** @var AffiliateLink $linkB */
                $linkB = $b['link'];

                // 1. priority DESC
                $priorityCompare = $linkB->priority <=> $linkA->priority;
                if ($priorityCompare !== 0) {
                    return $priorityCompare;
                }

                // 2. specificity DESC (kelas > tingkat > mapel > umum)
                $specCompare = $b['specificity'] <=> $a['specificity'];
                if ($specCompare !== 0) {
                    return $specCompare;
                }

                // 3. sort_order ASC
                $sortCompare = $linkA->sort_order <=> $linkB->sort_order;
                if ($sortCompare !== 0) {
                    return $sortCompare;
                }

                return $linkA->id <=> $linkB->id;
            })
            ->take($limit)
            ->pluck('link')
            ->values();

        return $matched;
    }

    /**
     * Record that these links were displayed (for max_display enforcement).
     *
     * @param  Collection<int, AffiliateLink>  $links
     */
    public function recordDisplays(Collection $links): void
    {
        if ($links->isEmpty()) {
            return;
        }

        $ids = $links->pluck('id')->all();
        AffiliateLink::query()->whereIn('id', $ids)->increment('display_count');
        Cache::forget('sampein.affiliate_links.active');
    }

    /**
     * Returns null if link has targets and none match.
     * Returns 0 if link has no targets (universal).
     * Returns > 0 weighted by specificity: grade (300) > level (200) > subject-only (100).
     *
     * @param  Collection<int, AffiliateLinkTarget>  $targets
     */
    private function calculateSpecificity(
        Collection $targets,
        ?int $levelId,
        ?int $gradeId,
        ?int $subjectId,
    ): ?int {
        if ($targets->isEmpty()) {
            return 0;
        }

        $bestScore = null;

        foreach ($targets as $target) {
            $matchesLevel = $target->level_id === null || $target->level_id === $levelId;
            $matchesGrade = $target->grade_id === null || $target->grade_id === $gradeId;
            $matchesSubject = $target->subject_id === null || $target->subject_id === $subjectId;

            if (! ($matchesLevel && $matchesGrade && $matchesSubject)) {
                continue;
            }

            $score = 0;
            if ($target->grade_id !== null) {
                $score += 300;
            } elseif ($target->level_id !== null) {
                $score += 200;
            }

            if ($target->subject_id !== null) {
                $score += 100;
            }

            if ($bestScore === null || $score > $bestScore) {
                $bestScore = $score;
            }
        }

        return $bestScore;
    }
}
