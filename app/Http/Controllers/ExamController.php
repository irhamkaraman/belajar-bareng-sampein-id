<?php

namespace App\Http\Controllers;

use App\Http\Requests\StartAttemptRequest;
use App\Http\Requests\SubmitAttemptRequest;
use App\Models\Attempt;
use App\Models\ExamSet;
use App\Models\Setting;
use App\Services\AffiliateSelector;
use App\Services\ScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function intro(ExamSet $examSet): View
    {
        abort_unless($examSet->is_published, 404);

        $examSet->load(['subject', 'grade.level'])
            ->loadCount('questions')
            ->loadSum('questions', 'points');

        abort_unless($examSet->subject->is_active && $examSet->grade->is_active, 404);

        return view('pages.exam-intro', [
            'examSet' => $examSet,
        ]);
    }

    public function start(StartAttemptRequest $request, ExamSet $examSet): RedirectResponse
    {
        abort_unless($examSet->is_published, 404);

        $attempt = Attempt::query()->create([
            'uuid' => (string) Str::uuid(),
            'exam_set_id' => $examSet->id,
            'session_id' => $request->session()->getId() ?: Str::random(32),
            'participant_name' => $request->validated('participant_name') ?: null,
            'started_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('attempt.work', $attempt);
    }

    public function work(Attempt $attempt, AffiliateSelector $affiliateSelector): View|RedirectResponse
    {
        if ($attempt->isFinished()) {
            return redirect()->route('attempt.result', $attempt);
        }

        $attempt->load([
            'examSet.subject',
            'examSet.grade.level',
            'examSet.questions' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            // Only select safe columns on options: NEVER expose is_correct!
            'examSet.questions.options' => fn ($q) => $q->select(['id', 'question_id', 'label', 'body', 'image_path', 'sort_order'])->orderBy('sort_order')->orderBy('id'),
        ]);

        $examSet = $attempt->examSet;
        abort_unless($examSet->is_published, 404);

        $questions = $examSet->questions;
        if ($examSet->shuffle_questions) {
            $questions = $questions->sortBy(fn ($q) => crc32($attempt->uuid.'-q-'.$q->id))->values();
        }

        if ($examSet->shuffle_options) {
            $labels = ['A', 'B', 'C', 'D', 'E'];
            $questions->each(function ($question) use ($attempt, $labels): void {
                $shuffled = $question->options
                    ->sortBy(fn ($opt) => crc32($attempt->uuid.'-o-'.$opt->id))
                    ->values();

                $shuffled->each(function ($opt, int $idx) use ($labels): void {
                    $opt->display_label = $labels[$idx] ?? $opt->label;
                });

                $question->setRelation('options', $shuffled);
            });
        } else {
            $questions->each(function ($question): void {
                $question->options->each(function ($opt): void {
                    $opt->display_label = $opt->label;
                });
            });
        }

        $remainingSeconds = null;
        if ($examSet->duration_minutes !== null) {
            $deadline = $attempt->started_at->copy()->addMinutes($examSet->duration_minutes);
            $remainingSeconds = max(0, (int) now()->diffInSeconds($deadline, false));
        }

        $gateEnabled = Setting::getBool('affiliate_gate_enabled', true);
        $showCount = max(1, Setting::getInt('affiliate_show_count', 3));
        $affiliateLinks = $gateEnabled ? $affiliateSelector->selectForExamSet($examSet, $showCount) : collect();
        $hasAffiliateLinks = $affiliateLinks->isNotEmpty();

        if ($hasAffiliateLinks) {
            $affiliateSelector->recordDisplays($affiliateLinks);
        }

        return view('pages.exam-work', [
            'attempt' => $attempt,
            'examSet' => $examSet,
            'questions' => $questions,
            'remainingSeconds' => $remainingSeconds,
            'affiliateLinks' => $affiliateLinks,
            'hasAffiliateLinks' => $hasAffiliateLinks,
        ]);
    }

    public function submit(SubmitAttemptRequest $request, Attempt $attempt, ScoringService $scoringService): RedirectResponse
    {
        if ($attempt->isFinished()) {
            return redirect()->route('attempt.result', $attempt);
        }

        $scoringService->scoreAttempt($attempt, $request->validated('answers', []));

        return redirect()->route('attempt.result', $attempt);
    }

    public function result(Attempt $attempt, AffiliateSelector $affiliateSelector): View|RedirectResponse
    {
        if (! $attempt->isFinished()) {
            return redirect()->route('attempt.work', $attempt);
        }

        $attempt->load([
            'examSet.subject',
            'examSet.grade.level',
            'answers.question',
        ]);

        $hasEssay = $attempt->examSet->questions->contains(fn ($q) => $q->isEssay());

        $gateEnabled = Setting::getBool('affiliate_gate_enabled', true);
        $showCount = max(1, Setting::getInt('affiliate_show_count', 3));
        $needsModal = $gateEnabled && ! $attempt->isExplanationUnlocked();
        $affiliateLinks = $needsModal ? $affiliateSelector->selectForExamSet($attempt->examSet, $showCount) : collect();
        $showAffiliateModal = $needsModal && $affiliateLinks->isNotEmpty();

        if ($showAffiliateModal) {
            $affiliateSelector->recordDisplays($affiliateLinks);
        }

        return view('pages.result', [
            'attempt' => $attempt,
            'examSet' => $attempt->examSet,
            'hasEssay' => $hasEssay,
            'affiliateLinks' => $affiliateLinks,
            'showAffiliateModal' => $showAffiliateModal,
        ]);
    }

    public function explanation(Attempt $attempt, AffiliateSelector $affiliateSelector): View|RedirectResponse
    {
        if (! $attempt->isFinished()) {
            return redirect()->route('attempt.work', $attempt);
        }

        $attempt->load([
            'examSet.subject',
            'examSet.grade.level',
        ]);

        $gateEnabled = Setting::getBool('affiliate_gate_enabled', true);
        $showCount = max(1, Setting::getInt('affiliate_show_count', 3));

        if ($gateEnabled && ! $attempt->isExplanationUnlocked()) {
            $affiliateLinks = $affiliateSelector->selectForExamSet($attempt->examSet, $showCount);

            if ($affiliateLinks->isNotEmpty()) {
                return redirect()->route('attempt.result', [
                    'attempt' => $attempt,
                    'buka_pembahasan' => 1,
                ]);
            }
        }

        $attempt->load([
            'examSet.questions.options',
            'examSet.questions.essayAnswerKey',
            'answers.selectedOption',
        ]);

        $answersByQuestion = $attempt->answers->keyBy('question_id');
        $bottomAffiliate = $affiliateSelector->selectForExamSet($attempt->examSet, 1)->first();

        return view('pages.explanation', [
            'attempt' => $attempt,
            'examSet' => $attempt->examSet,
            'questions' => $attempt->examSet->questions,
            'answersByQuestion' => $answersByQuestion,
            'bottomAffiliate' => $bottomAffiliate,
        ]);
    }

    public function unlockExplanation(Attempt $attempt): RedirectResponse
    {
        if (! $attempt->isFinished()) {
            return redirect()->route('attempt.work', $attempt);
        }

        if ($attempt->explanation_unlocked_at === null) {
            $attempt->update(['explanation_unlocked_at' => now()]);
        }

        return redirect()->route('attempt.explanation', $attempt);
    }
}
