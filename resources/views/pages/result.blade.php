@php
    $subject = $examSet->subject;
    $grade = $examSet->grade;
    $level = $grade->level;
    $scoreRounded = round((float) $attempt->score);
    $circumference = 2 * pi() * 54;
    $dashOffset = $circumference - ($circumference * min(100, max(0, $scoreRounded)) / 100);
    $showAffiliateModal = $showAffiliateModal ?? false;
@endphp
<x-layouts.app :title="'Hasil: ' . $examSet->title" :noindex="true">
    <div
        x-data="{
            hasAffiliateModal: @js($showAffiliateModal),
            init() {
                if (!this.hasAffiliateModal) {
                    return;
                }
                const params = new URLSearchParams(window.location.search);
                if (params.get('buka_pembahasan') === '1') {
                    this.$nextTick(() => {
                        this.openExplanationModal();
                    });
                }
            },
            openExplanationModal() {
                window.dispatchEvent(new CustomEvent('open-affiliate-modal', {
                    detail: { id: 'affiliate-explanation-modal' }
                }));
            }
        }"
        x-init="init()"
        class="mx-auto max-w-4xl px-4 py-6 sm:px-6 sm:py-8"
    >
        <x-breadcrumb
            :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => $subject->name, 'url' => route('catalog.levels', $subject)],
                ['label' => $level->name, 'url' => route('catalog.grades', [$subject, $level])],
                ['label' => $grade->name, 'url' => route('catalog.exam-sets', [$subject, $level, $grade])],
                ['label' => 'Hasil Latihan'],
            ]"
            :back-url="route('catalog.exam-sets', [$subject, $level, $grade])"
            back-label="Pilih Soal Lain"
        />

        <div class="rounded-3xl border-2 border-purple-200 bg-white p-6 sm:p-8 shadow-sm text-center space-y-6">
            <div class="space-y-2">
                @if ($attempt->participant_name)
                    <p class="text-lg font-extrabold text-brand">Hebat sudah menyelesaikan latihan, {{ $attempt->participant_name }}!</p>
                @endif
                <h1 class="text-3xl sm:text-4xl font-black text-brand-dark">{{ $examSet->title }}</h1>
            </div>

            {{-- Purple Circular Gauge Score --}}
            <div class="flex flex-col items-center justify-center gap-4">
                <div class="relative flex h-40 w-40 items-center justify-center">
                    <svg class="h-full w-full -rotate-90" viewBox="0 0 120 120" aria-hidden="true">
                        <circle cx="60" cy="60" r="54" stroke="#DDD6FE" stroke-width="12" fill="none" />
                        @if ($scoreRounded > 0)
                            <circle
                                cx="60"
                                cy="60"
                                r="54"
                                stroke="#6D28D9"
                                stroke-width="12"
                                stroke-linecap="round"
                                fill="none"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $dashOffset }}"
                            />
                        @endif
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-5xl font-black text-brand-dark">{{ $scoreRounded }}</span>
                        <span class="text-sm font-bold text-ink/60">dari 100</span>
                    </div>
                </div>

                @if ($attempt->is_passed)
                    <div class="inline-flex items-center gap-2 rounded-full bg-green-100 px-6 py-2 text-xl font-black text-green-800">
                        <x-heroicon-o-trophy class="h-6 w-6 text-green-700 shrink-0" aria-hidden="true" />
                        <span>Lulus</span>
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 rounded-full bg-yellow-100 px-6 py-2 text-xl font-black text-amber-900">
                        <x-heroicon-o-sparkles class="h-6 w-6 text-amber-700 shrink-0" aria-hidden="true" />
                        <span>Ayo coba lagi</span>
                    </div>
                @endif
            </div>

            {{-- Summary Stats --}}
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 text-left">
                <div class="rounded-2xl bg-brand-soft p-5">
                    <p class="text-sm font-bold text-ink/60">Jawaban Benar</p>
                    <p class="mt-1 text-2xl font-black text-green-700">{{ $attempt->correct_count }}</p>
                </div>
                <div class="rounded-2xl bg-brand-soft p-5">
                    <p class="text-sm font-bold text-ink/60">Perlu Diperbaiki</p>
                    <p class="mt-1 text-2xl font-black text-rose-700">{{ $attempt->wrong_count }}</p>
                </div>
                <div class="rounded-2xl bg-brand-soft p-5">
                    <p class="text-sm font-bold text-ink/60">Total Poin</p>
                    <p class="mt-1 text-2xl font-black text-brand-dark">
                        {{ rtrim(rtrim(number_format((float) $attempt->earned_points, 2, '.', ''), '0'), '.') }} / {{ rtrim(rtrim(number_format((float) $attempt->total_points, 2, '.', ''), '0'), '.') }}
                    </p>
                </div>
                <div class="rounded-2xl bg-brand-soft p-5">
                    <p class="text-sm font-bold text-ink/60">Target KKM</p>
                    <p class="mt-1 text-2xl font-black text-brand-dark">{{ $examSet->pass_score }}</p>
                </div>
            </div>

            @if ($hasEssay)
                <div class="rounded-2xl border border-purple-200 bg-brand-soft/60 p-4 text-base text-ink/80">
                    <strong>Info Penilaian Esai:</strong> Soal esai dinilai otomatis berdasarkan kecocokan kata kunci (perkiraan). Kamu bisa mencocokkan jawaban idealnya di halaman pembahasan.
                </div>
            @endif

            {{-- Actions --}}
            <div class="space-y-4 pt-2">
                @if ($showAffiliateModal)
                    <button
                        type="button"
                        @click="openExplanationModal()"
                        class="inline-flex min-h-[60px] w-full items-center justify-center gap-2 rounded-2xl bg-brand px-8 py-4 text-xl font-black text-white shadow-md transition hover:bg-brand-dark cursor-pointer"
                    >
                        <span>Lihat Pembahasan</span>
                        <x-heroicon-o-arrow-right class="h-6 w-6 shrink-0" aria-hidden="true" />
                    </button>
                @else
                    <a href="{{ route('attempt.explanation', $attempt) }}"
                       class="inline-flex min-h-[60px] w-full items-center justify-center gap-2 rounded-2xl bg-brand px-8 py-4 text-xl font-black text-white shadow-md transition hover:bg-brand-dark">
                        <span>Lihat Pembahasan</span>
                        <x-heroicon-o-arrow-right class="h-6 w-6 shrink-0" aria-hidden="true" />
                    </a>
                @endif

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <a href="{{ route('exam.intro', $examSet) }}"
                       class="inline-flex min-h-[56px] w-full items-center justify-center rounded-2xl border-2 border-purple-200 bg-white px-6 py-3 text-lg font-extrabold text-brand-dark hover:bg-brand-soft transition">
                        Ulangi Soal
                    </a>
                    <a href="{{ route('catalog.exam-sets', [$subject, $level, $grade]) }}"
                       class="inline-flex min-h-[56px] w-full items-center justify-center rounded-2xl border-2 border-purple-200 bg-white px-6 py-3 text-lg font-extrabold text-brand-dark hover:bg-brand-soft transition">
                        Pilih Soal Lain
                    </a>
                </div>
            </div>
        </div>

        @if ($showAffiliateModal)
            <x-affiliate-modal
                id="affiliate-explanation-modal"
                :exam-set="$examSet"
                :attempt="$attempt"
                :links="$affiliateLinks ?? null"
                :unlock-url="route('attempt.unlock', $attempt)"
                heading="Rekomendasi Teman Belajar"
                subtitle="Cek rekomendasi belajar di bawah ini atau tunggu hitung mundur selesai untuk membuka pembahasan lengkap."
                skip-label="Lewati ke Pembahasan"
            />
        @endif
    </div>
</x-layouts.app>
