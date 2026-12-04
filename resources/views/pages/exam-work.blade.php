@php
    $questionIds = $questions->pluck('id')->values()->all();
@endphp
<x-layouts.app :title="'Kerjakan: ' . $examSet->title" :noindex="true" :sticky-header="false">
    <div
        x-data="examWorkspace({
            storageKey: 'sampein_attempt_{{ $attempt->uuid }}',
            questionIds: @js($questionIds),
            remainingSeconds: @js($remainingSeconds),
            hasSubmitAffiliateModal: @js($hasAffiliateLinks ?? false),
        })"
        x-init="init()"
    >
        {{-- Full-width slim sticky progress & timer bar (no floating rounded overlap) --}}
        <div class="sticky top-0 z-30 border-b-2 border-purple-100 bg-white shadow-sm">
            <div class="mx-auto max-w-4xl px-4 py-3 sm:px-6 sm:py-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-ink/60">{{ $examSet->subject->name }} | {{ $examSet->grade->name }}</p>
                        <p class="text-lg sm:text-xl font-black text-brand-dark">
                            Soal <span x-text="currentIndex + 1">1</span> dari {{ $questions->count() }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-brand-soft px-4 py-1.5 text-sm font-extrabold text-brand-dark">
                            Terjawab: <span x-text="answeredCount()">0</span>/{{ $questions->count() }}
                        </span>

                        @if ($remainingSeconds !== null)
                            <div
                                class="inline-flex items-center gap-2 rounded-2xl px-4 py-2 text-lg font-black"
                                :class="secondsLeft <= 60 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-amber-900'"
                                aria-live="polite"
                            >
                                <x-heroicon-o-clock class="h-5 w-5 shrink-0" aria-hidden="true" />
                                <span x-text="formattedTime()">00:00</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Progress bar --}}
                <div class="mt-2.5 h-2.5 w-full overflow-hidden rounded-full bg-brand-soft" role="progressbar" :aria-valuenow="currentIndex + 1" aria-valuemin="1" aria-valuemax="{{ $questions->count() }}">
                    <div class="h-full rounded-full bg-brand transition-all duration-300" :style="'width: ' + progressPercent() + '%'"></div>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 sm:py-8 space-y-6">
            {{-- Question navigation chips (scrolls naturally, never blocks question text) --}}
            <div class="rounded-3xl border-2 border-purple-100 bg-brand-soft/40 p-4 sm:p-5">
                <p class="mb-3 text-sm font-extrabold text-brand-dark">Navigasi Nomor Soal</p>
                <div class="flex flex-wrap gap-2" aria-label="Navigasi nomor soal">
                    @foreach ($questions as $index => $q)
                        <button
                            type="button"
                            @click="goTo({{ $index }})"
                            class="inline-flex h-11 min-w-[44px] items-center justify-center rounded-xl px-3 text-base font-extrabold transition cursor-pointer"
                            :class="chipClass({{ $index }}, '{{ $q->id }}')"
                            aria-label="Ke soal nomor {{ $index + 1 }}"
                        >
                            {{ $index + 1 }}
                        </button>
                    @endforeach
                </div>
            </div>

        <form id="exam-submit-form" method="POST" action="{{ route('attempt.submit', $attempt) }}" @submit="clearStorage()">
            @csrf

            @foreach ($questions as $index => $question)
                <section
                    x-show="currentIndex === {{ $index }}"
                    x-cloak
                    class="rounded-3xl border-2 border-purple-200 bg-white p-6 sm:p-8 shadow-sm space-y-6"
                    aria-label="Soal nomor {{ $index + 1 }}"
                >
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center rounded-full bg-brand-soft px-4 py-1 text-sm font-extrabold text-brand-dark">
                            Soal #{{ $index + 1 }} | {{ $question->type->label() }}
                        </span>
                        <span class="text-sm font-bold text-ink/60">
                            {{ $question->points }} poin
                        </span>
                    </div>

                    <div class="prose-question text-[20px] sm:text-[22px] font-bold leading-relaxed text-ink">
                        {!! $question->body !!}
                    </div>

                    @if ($question->image_path)
                        <div class="overflow-hidden rounded-2xl border border-purple-100 bg-brand-soft/40 p-2">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($question->image_path) }}"
                                 alt="Gambar pendukung soal {{ $index + 1 }}"
                                 class="max-h-80 w-auto mx-auto rounded-xl object-contain">
                        </div>
                    @endif

                    @if ($question->isMultipleChoice())
                        <div class="space-y-3" role="radiogroup" aria-label="Pilihan jawaban soal {{ $index + 1 }}">
                            @foreach ($question->options as $option)
                                @php
                                    $displayLabel = $option->display_label ?? $option->label;
                                @endphp
                                <label
                                    class="flex min-h-[64px] w-full cursor-pointer items-center gap-4 rounded-2xl border-2 p-4 sm:p-5 transition"
                                    :class="String(answers['{{ $question->id }}']) === '{{ $option->id }}'
                                        ? 'border-brand bg-brand-soft shadow-xs'
                                        : 'border-purple-100 bg-white hover:border-purple-300 hover:bg-purple-50/40'"
                                >
                                    <input
                                        type="radio"
                                        name="answers[{{ $question->id }}]"
                                        value="{{ $option->id }}"
                                        x-model="answers['{{ $question->id }}']"
                                        @change="saveStorage()"
                                        class="sr-only"
                                    >
                                    <span
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-lg font-black transition"
                                        :class="String(answers['{{ $question->id }}']) === '{{ $option->id }}'
                                            ? 'bg-brand text-white'
                                            : 'bg-brand-soft text-brand-dark'"
                                    >
                                        {{ $displayLabel }}
                                    </span>
                                    <div class="flex-1 space-y-2">
                                        <span class="block text-lg sm:text-xl font-bold text-ink leading-snug">
                                            {{ $option->body }}
                                        </span>
                                        @if ($option->image_path)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($option->image_path) }}"
                                                 alt="Gambar opsi {{ $displayLabel }}"
                                                 class="max-h-40 rounded-xl object-contain">
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <div>
                            <label for="essay-{{ $question->id }}" class="block text-base font-extrabold text-brand-dark mb-2">
                                Tulis Jawabanmu di Sini:
                            </label>
                            <textarea
                                id="essay-{{ $question->id }}"
                                name="answers[{{ $question->id }}]"
                                rows="6"
                                x-model="answers['{{ $question->id }}']"
                                @input="saveStorage()"
                                placeholder="Ketik jawabanmu dengan jelas ya..."
                                class="w-full rounded-2xl border-2 border-purple-200 bg-white p-4 sm:p-5 text-[18px] leading-relaxed font-medium text-ink placeholder:text-ink/40 focus:border-brand focus:outline-none"
                            ></textarea>
                        </div>
                    @endif
                </section>
            @endforeach

            {{-- Bottom Navigation Buttons --}}
            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <button
                    type="button"
                    @click="prev()"
                    :disabled="currentIndex === 0"
                    class="inline-flex min-h-[56px] w-full sm:w-auto items-center justify-center gap-2 rounded-2xl border-2 border-purple-200 bg-white px-7 py-3 text-lg font-extrabold text-brand-dark transition hover:bg-brand-soft disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                >
                    <x-heroicon-o-arrow-left class="h-5 w-5 shrink-0" aria-hidden="true" />
                    <span>Sebelumnya</span>
                </button>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button
                        type="button"
                        x-show="currentIndex < totalQuestions - 1"
                        @click="next()"
                        class="inline-flex min-h-[56px] w-full sm:w-auto items-center justify-center gap-2 rounded-2xl bg-brand px-8 py-3 text-lg font-extrabold text-white shadow-sm transition hover:bg-brand-dark cursor-pointer"
                    >
                        <span>Selanjutnya</span>
                        <x-heroicon-o-arrow-right class="h-5 w-5 shrink-0" aria-hidden="true" />
                    </button>

                    <button
                        type="button"
                        @click="requestFinish()"
                        class="inline-flex min-h-[56px] w-full sm:w-auto items-center justify-center gap-2 rounded-2xl bg-accent px-8 py-3 text-lg font-black text-ink shadow-sm transition hover:brightness-95 cursor-pointer"
                    >
                        <x-heroicon-o-check-circle class="h-5 w-5 shrink-0" aria-hidden="true" />
                        <span>Selesai &amp; Kumpulkan</span>
                    </button>
                </div>
            </div>
        </form>
        </div>

        {{-- Confirmation Modal --}}
        <div
            x-show="showConfirmModal"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="confirm-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center bg-ink/60 p-4 backdrop-blur-xs"
        >
            <div class="w-full max-w-md rounded-3xl bg-white p-6 sm:p-8 shadow-xl space-y-5">
                <h2 id="confirm-modal-title" class="text-2xl font-black text-brand-dark">
                    Kumpulkan Jawaban?
                </h2>
                <p class="text-lg text-ink/80" x-show="unansweredCount() > 0">
                    Masih ada <strong class="text-brand" x-text="unansweredCount()"></strong> soal yang belum dijawab. Yakin mau langsung mengumpulkan?
                </p>
                <p class="text-lg text-ink/80" x-show="unansweredCount() === 0">
                    Semua soal sudah dijawab! Yuk kumpulkan sekarang untuk melihat nilaimu.
                </p>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button
                        type="button"
                        @click="showConfirmModal = false"
                        class="inline-flex min-h-[56px] flex-1 items-center justify-center rounded-2xl border-2 border-purple-200 bg-white px-5 py-3 text-lg font-extrabold text-brand-dark hover:bg-brand-soft cursor-pointer"
                    >
                        Cek Lagi
                    </button>
                    <button
                        type="button"
                        @click="confirmSubmit()"
                        class="inline-flex min-h-[56px] flex-1 items-center justify-center rounded-2xl bg-brand px-5 py-3 text-lg font-extrabold text-white hover:bg-brand-dark cursor-pointer"
                    >
                        Ya, Kumpulkan!
                    </button>
                </div>
            </div>
        </div>

        <x-affiliate-modal
            id="affiliate-submit-modal"
            :exam-set="$examSet"
            :attempt="$attempt"
            :links="$affiliateLinks ?? null"
            heading="Sebelum Lihat Hasil, Cek Rekomendasi Ini"
            subtitle="Klik rekomendasi produk belajar di bawah atau tunggu hitung mundur selesai untuk melihat nilaimu."
            skip-label="Lewati & Lihat Nilai"
            continue-form-id="exam-submit-form"
            :unlock-on-ad-click="false"
        />
    </div>

    <script>
        function examWorkspace(config) {
            return {
                storageKey: config.storageKey,
                questionIds: config.questionIds,
                totalQuestions: config.questionIds.length,
                secondsLeft: config.remainingSeconds,
                hasSubmitAffiliateModal: Boolean(config.hasSubmitAffiliateModal),
                currentIndex: 0,
                answers: {},
                showConfirmModal: false,
                timerHandle: null,

                init() {
                    this.questionIds.forEach((id) => {
                        this.answers[String(id)] = '';
                    });

                    try {
                        const saved = sessionStorage.getItem(this.storageKey);
                        if (saved) {
                            const parsed = JSON.parse(saved);
                            if (parsed.answers && typeof parsed.answers === 'object') {
                                Object.keys(parsed.answers).forEach((k) => {
                                    if (Object.prototype.hasOwnProperty.call(this.answers, k)) {
                                        this.answers[k] = parsed.answers[k];
                                    }
                                });
                            }
                            if (typeof parsed.currentIndex === 'number' && parsed.currentIndex >= 0 && parsed.currentIndex < this.totalQuestions) {
                                this.currentIndex = parsed.currentIndex;
                            }
                        }
                    } catch (e) {}

                    if (this.secondsLeft !== null) {
                        this.timerHandle = setInterval(() => {
                            if (this.secondsLeft > 0) {
                                this.secondsLeft--;
                            }
                            if (this.secondsLeft <= 0) {
                                clearInterval(this.timerHandle);
                                this.submitNow();
                            }
                        }, 1000);
                    }

                    window.addEventListener('affiliate-modal-completed', (event) => {
                        if (event.detail && event.detail.id === 'affiliate-submit-modal') {
                            this.clearStorage();
                            const form = document.getElementById('exam-submit-form');
                            if (form && !form.dataset.submitting) {
                                form.dataset.submitting = '1';
                                form.submit();
                            }
                        }
                    });
                },

                saveStorage() {
                    try {
                        sessionStorage.setItem(this.storageKey, JSON.stringify({
                            currentIndex: this.currentIndex,
                            answers: this.answers,
                        }));
                    } catch (e) {}
                },

                clearStorage() {
                    try {
                        sessionStorage.removeItem(this.storageKey);
                    } catch (e) {}
                },

                goTo(index) {
                    this.currentIndex = index;
                    this.saveStorage();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                prev() {
                    if (this.currentIndex > 0) {
                        this.goTo(this.currentIndex - 1);
                    }
                },

                next() {
                    if (this.currentIndex < this.totalQuestions - 1) {
                        this.goTo(this.currentIndex + 1);
                    }
                },

                isAnswered(questionId) {
                    const val = this.answers[String(questionId)];
                    return val !== undefined && val !== null && String(val).trim() !== '';
                },

                answeredCount() {
                    return this.questionIds.filter((id) => this.isAnswered(id)).length;
                },

                unansweredCount() {
                    return this.totalQuestions - this.answeredCount();
                },

                progressPercent() {
                    if (this.totalQuestions === 0) return 100;
                    return Math.round(((this.currentIndex + 1) / this.totalQuestions) * 100);
                },

                chipClass(index, questionId) {
                    if (index === this.currentIndex) {
                        return 'bg-brand text-white ring-2 ring-brand ring-offset-2';
                    }
                    if (this.isAnswered(questionId)) {
                        return 'bg-brand-soft text-brand-dark border-2 border-brand';
                    }
                    return 'bg-gray-100 text-ink/70 border border-gray-200 hover:bg-purple-50';
                },

                formattedTime() {
                    if (this.secondsLeft === null) return '';
                    const mins = Math.floor(this.secondsLeft / 60);
                    const secs = this.secondsLeft % 60;
                    return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
                },

                requestFinish() {
                    if (this.unansweredCount() > 0) {
                        this.showConfirmModal = true;
                        return;
                    }
                    this.showConfirmModal = true;
                },

                confirmSubmit() {
                    this.showConfirmModal = false;
                    if (this.hasSubmitAffiliateModal) {
                        window.dispatchEvent(new CustomEvent('open-affiliate-modal', {
                            detail: { id: 'affiliate-submit-modal' }
                        }));
                        return;
                    }
                    this.submitNow();
                },

                submitNow() {
                    this.clearStorage();
                    const form = document.getElementById('exam-submit-form');
                    if (form && !form.dataset.submitting) {
                        form.dataset.submitting = '1';
                        form.submit();
                    }
                },
            };
        }
    </script>
</x-layouts.app>
