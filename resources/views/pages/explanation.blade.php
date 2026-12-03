@php
    $subject = $examSet->subject;
    $grade = $examSet->grade;
    $level = $grade->level;
@endphp
<x-layouts.app :title="'Pembahasan: ' . $examSet->title" :noindex="true">
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-10 space-y-8">
        <x-breadcrumb
            :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => $subject->name, 'url' => route('catalog.levels', $subject)],
                ['label' => $level->name, 'url' => route('catalog.grades', [$subject, $level])],
                ['label' => $grade->name, 'url' => route('catalog.exam-sets', [$subject, $level, $grade])],
                ['label' => 'Hasil', 'url' => route('attempt.result', $attempt)],
                ['label' => 'Pembahasan'],
            ]"
            :back-url="route('attempt.result', $attempt)"
            back-label="Kembali ke Hasil"
        />

        <div class="rounded-3xl bg-brand-soft border border-purple-200 p-6 sm:p-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-brand-dark">Pembahasan: {{ $examSet->title }}</h1>
                <p class="mt-1 text-lg text-ink/80">Skor kamu: <strong class="text-brand">{{ round((float) $attempt->score) }}</strong> ({{ $attempt->correct_count }} benar, {{ $attempt->wrong_count }} perlu diperbaiki)</p>
            </div>
            <a href="{{ route('exam.intro', $examSet) }}"
               class="inline-flex min-h-[56px] items-center justify-center rounded-2xl bg-brand px-6 py-3 text-lg font-extrabold text-white hover:bg-brand-dark transition">
                Ulangi Latihan
            </a>
        </div>

        <div class="space-y-6">
            @foreach ($questions as $index => $question)
                @php
                    $attemptAnswer = $answersByQuestion->get($question->id);
                    $isCorrect = (bool) ($attemptAnswer?->is_correct ?? false);
                @endphp
                <article class="rounded-3xl border-2 {{ $isCorrect ? 'border-green-200' : 'border-rose-200' }} bg-white p-6 sm:p-8 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-full bg-brand-soft px-4 py-1 text-sm font-extrabold text-brand-dark">
                            Soal #{{ $index + 1 }} | {{ $question->type->label() }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-4 py-1 text-sm font-extrabold {{ $isCorrect ? 'bg-green-100 text-green-800' : 'bg-rose-100 text-rose-800' }}">
                            @if ($isCorrect)
                                <x-heroicon-o-check-circle class="h-4 w-4 shrink-0" aria-hidden="true" />
                            @else
                                <x-heroicon-o-x-circle class="h-4 w-4 shrink-0" aria-hidden="true" />
                            @endif
                            <span>
                                {{ $isCorrect ? 'Benar' : 'Belum Tepat' }}
                                ({{ rtrim(rtrim(number_format((float) ($attemptAnswer?->earned_points ?? 0), 2, '.', ''), '0'), '.') }}/{{ $question->points }} poin)
                            </span>
                        </span>
                    </div>

                    <div class="prose-question text-xl font-bold text-ink leading-relaxed">
                        {!! $question->body !!}
                    </div>

                    @if ($question->image_path)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($question->image_path) }}"
                             alt="Gambar soal {{ $index + 1 }}"
                             class="max-h-72 rounded-2xl object-contain">
                    @endif

                    @if ($question->isMultipleChoice())
                        <div class="space-y-2.5">
                            @foreach ($question->options as $option)
                                @php
                                    $isSelected = $attemptAnswer?->selected_option_id === $option->id;
                                    $isRightOption = (bool) $option->is_correct;
                                @endphp
                                <div class="flex items-center gap-3 rounded-2xl border-2 p-4 {{ $isRightOption ? 'border-green-500 bg-green-50' : ($isSelected ? 'border-rose-400 bg-rose-50' : 'border-purple-100 bg-white') }}">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-base font-black {{ $isRightOption ? 'bg-green-600 text-white' : ($isSelected ? 'bg-rose-600 text-white' : 'bg-brand-soft text-brand-dark') }}">
                                        {{ $option->label }}
                                    </span>
                                    <span class="flex-1 text-lg font-bold text-ink">{{ $option->body }}</span>
                                    @if ($isRightOption)
                                        <span class="text-sm font-black text-green-700">Kunci Jawaban</span>
                                    @elseif ($isSelected)
                                        <span class="text-sm font-black text-rose-700">Pilihanmu</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-purple-200 bg-gray-50 p-4">
                                <p class="text-sm font-extrabold text-ink/60 mb-1">Jawabanmu:</p>
                                <p class="text-lg font-medium text-ink">{{ $attemptAnswer?->essay_answer ?: '(Tidak dijawab)' }}</p>
                            </div>
                            <div class="rounded-2xl border border-green-300 bg-green-50 p-4">
                                <p class="text-sm font-extrabold text-green-800 mb-1">Jawaban Ideal:</p>
                                <p class="text-lg font-medium text-ink">{{ $question->essayAnswerKey?->model_answer ?: '-' }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($question->explanation)
                        <div class="rounded-2xl bg-brand-soft p-5 border border-purple-200">
                            <p class="text-base font-black text-brand-dark mb-1">Pembahasan:</p>
                            <div class="prose-question text-lg leading-relaxed text-ink/90">
                                {!! $question->explanation !!}
                            </div>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>

        @if ($bottomAffiliate)
            <div class="pt-4 space-y-3">
                <h2 class="text-2xl font-black text-brand-dark">Rekomendasi Belajar Tambahan</h2>
                <x-affiliate-card :link="$bottomAffiliate" :attempt="$attempt" />
            </div>
        @endif

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('catalog.exam-sets', [$subject, $level, $grade]) }}"
               class="inline-flex min-h-[56px] flex-1 items-center justify-center rounded-2xl bg-brand px-6 py-3 text-lg font-extrabold text-white hover:bg-brand-dark transition">
                Pilih Paket Soal Lain
            </a>
            <a href="{{ route('home') }}"
               class="inline-flex min-h-[56px] flex-1 items-center justify-center rounded-2xl border-2 border-purple-200 bg-white px-6 py-3 text-lg font-extrabold text-brand-dark hover:bg-brand-soft transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</x-layouts.app>
