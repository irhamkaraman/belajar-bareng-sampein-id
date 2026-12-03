@php
    $subject = $examSet->subject;
    $grade = $examSet->grade;
    $level = $grade->level;

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $subject->name, 'item' => route('catalog.levels', $subject)],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $level->name, 'item' => route('catalog.grades', [$subject, $level])],
            ['@type' => 'ListItem', 'position' => 4, 'name' => $grade->name, 'item' => route('catalog.exam-sets', [$subject, $level, $grade])],
            ['@type' => 'ListItem', 'position' => 5, 'name' => $examSet->title, 'item' => route('exam.intro', $examSet)],
        ],
    ];

    $quizSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Quiz',
        'name' => $examSet->title,
        'description' => $examSet->description ?: "Latihan soal {$examSet->title} mata pelajaran {$subject->name} untuk {$grade->name} ({$level->name}).",
        'url' => route('exam.intro', $examSet),
        'inLanguage' => 'id',
        'isAccessibleForFree' => true,
        'educationalLevel' => "{$level->name} {$grade->name}",
        'about' => [
            '@type' => 'Thing',
            'name' => $subject->name,
        ],
        'provider' => [
            '@type' => 'EducationalOrganization',
            'name' => 'Sampein',
            'url' => url('/'),
        ],
        'datePublished' => $examSet->created_at?->toIso8601String(),
        'dateModified' => $examSet->updated_at?->toIso8601String(),
    ];
@endphp
<x-layouts.app :title="$examSet->title" :description="$examSet->description ?? ('Latihan soal ' . $examSet->title . ' untuk ' . $grade->name . ' ' . $level->name . ' gratis tanpa login di Sampein.')">
    @push('structured-data')
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode($quizSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-10 space-y-8">
        <x-breadcrumb
            :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => $subject->name, 'url' => route('catalog.levels', $subject)],
                ['label' => $level->name, 'url' => route('catalog.grades', [$subject, $level])],
                ['label' => $grade->name, 'url' => route('catalog.exam-sets', [$subject, $level, $grade])],
                ['label' => $examSet->title],
            ]"
            :back-url="route('catalog.exam-sets', [$subject, $level, $grade])"
            back-label="Kembali ke Daftar Soal"
        />

        <div class="rounded-3xl border-2 border-purple-200 bg-white p-6 sm:p-10 shadow-sm space-y-8">
            <div class="space-y-3">
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-brand-soft px-4 py-1 text-sm font-extrabold text-brand-dark">
                        {{ $subject->name }} | {{ $level->name }} | {{ $grade->name }}
                    </span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-brand-dark leading-tight">
                    {{ $examSet->title }}
                </h1>
                @if ($examSet->description)
                    <p class="text-lg leading-relaxed text-ink/80">{{ $examSet->description }}</p>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-brand-soft p-5">
                    <p class="text-sm font-bold text-ink/60">Jumlah Soal</p>
                    <p class="mt-1 text-2xl font-black text-brand-dark">{{ $examSet->questions_count }} Soal</p>
                </div>
                <div class="rounded-2xl bg-brand-soft p-5">
                    <p class="text-sm font-bold text-ink/60">Waktu Pengerjaan</p>
                    <p class="mt-1 text-2xl font-black text-brand-dark">
                        {{ $examSet->duration_minutes ? $examSet->duration_minutes . ' Menit' : 'Bebas Waktu' }}
                    </p>
                </div>
                <div class="rounded-2xl bg-brand-soft p-5">
                    <p class="text-sm font-bold text-ink/60">Nilai Lulus (KKM)</p>
                    <p class="mt-1 text-2xl font-black text-brand-dark">{{ $examSet->pass_score }}</p>
                </div>
            </div>

            @if ($examSet->questions_count === 0)
                <div class="rounded-2xl border-2 border-dashed border-purple-200 bg-brand-soft/50 p-6 text-center">
                    <p class="text-lg font-bold text-brand-dark">Soal pada paket ini belum diisi oleh admin.</p>
                </div>
            @else
                <form method="POST" action="{{ route('exam.start', $examSet) }}" class="space-y-6 border-t border-purple-100 pt-6">
                    @csrf

                    <div>
                        <label for="participant_name" class="block text-lg font-extrabold text-brand-dark mb-2">
                            Nama Kamu (Opsional)
                        </label>
                        <input
                            type="text"
                            id="participant_name"
                            name="participant_name"
                            value="{{ old('participant_name') }}"
                            maxlength="100"
                            placeholder="Contoh: Budi, Siti, atau kosongkan saja"
                            class="w-full min-h-[56px] rounded-2xl border-2 border-purple-200 bg-white px-5 py-3 text-lg font-semibold text-ink placeholder:text-ink/40 focus:border-brand focus:outline-none"
                        >
                        @error('participant_name')
                            <p class="mt-2 text-base font-bold text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-sm text-ink/65">Tidak perlu login atau daftar akun. Langsung kerjakan saja!</p>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex min-h-[60px] w-full items-center justify-center gap-2 rounded-2xl bg-brand px-8 py-4 text-xl font-black text-white shadow-md transition hover:bg-brand-dark active:scale-[0.99] cursor-pointer">
                        <span>Mulai Kerjakan Sekarang</span>
                        <x-heroicon-o-arrow-right class="h-6 w-6 shrink-0" aria-hidden="true" />
                    </button>
                </form>
            @endif
        </div>

        <section class="rounded-3xl border border-purple-100 bg-brand-soft/40 p-6 sm:p-8 space-y-3">
            <h2 class="text-xl sm:text-2xl font-black text-brand-dark">
                Informasi Latihan {{ $examSet->title }}
            </h2>
            <p class="text-base leading-relaxed text-ink/80">
                Paket latihan <strong>{{ $examSet->title }}</strong> ditujukan bagi siswa {{ $level->name }} {{ $grade->name }} pada mata pelajaran {{ $subject->name }}. Total terdapat {{ $examSet->questions_count }} butir soal dengan batas nilai lulus (KKM) {{ $examSet->pass_score }} dan {{ $examSet->duration_minutes ? 'durasi pengerjaan ' . $examSet->duration_minutes . ' menit' : 'waktu pengerjaan bebas tanpa batas' }}. Setelah selesai mengumpulkan jawaban, skor langsung ditampilkan beserta akses menuju pembahasan tiap soal.
            </p>
        </section>
    </div>
</x-layouts.app>
