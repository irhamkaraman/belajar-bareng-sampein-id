@php
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $subject->name, 'item' => route('catalog.levels', $subject)],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $level->name, 'item' => route('catalog.grades', [$subject, $level])],
            ['@type' => 'ListItem', 'position' => 4, 'name' => $grade->name, 'item' => route('catalog.exam-sets', [$subject, $level, $grade])],
        ],
    ];
    $collectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => "Paket Soal {$subject->name} {$grade->name} ({$level->name})",
        'description' => "Daftar paket soal latihan {$subject->name} untuk siswa {$grade->name} ({$level->name}) lengkap dengan skor langsung dan pembahasan.",
        'url' => route('catalog.exam-sets', [$subject, $level, $grade]),
        'inLanguage' => 'id',
    ];
@endphp
<x-layouts.app :title="$subject->name . ' ' . $grade->name" :description="'Daftar paket soal latihan ' . $subject->name . ' untuk ' . $grade->name . ' (' . $level->name . ') gratis tanpa login di Sampein.'">
    @push('structured-data')
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        <x-breadcrumb
            :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => $subject->name, 'url' => route('catalog.levels', $subject)],
                ['label' => $level->name, 'url' => route('catalog.grades', [$subject, $level])],
                ['label' => $grade->name],
            ]"
            :back-url="route('catalog.grades', [$subject, $level])"
            back-label="Ganti Kelas"
        />

        <div class="mb-8 rounded-3xl bg-brand-soft p-6 sm:p-8 border border-purple-100">
            <h1 class="text-3xl sm:text-4xl font-black text-brand-dark">
                Paket Soal {{ $subject->name }} - {{ $grade->name }}
            </h1>
            <p class="mt-2 text-lg text-ink/80">Pilih paket latihan soal di bawah ini untuk langsung dikerjakan.</p>
        </div>

        @if ($examSets->isEmpty())
            <div class="rounded-3xl border-2 border-dashed border-purple-200 bg-brand-soft/50 p-10 text-center space-y-4">
                <p class="text-2xl font-black text-brand-dark">Belum ada paket soal untuk {{ $grade->name }}</p>
                <p class="text-lg text-ink/75">Paket soal untuk kelas ini sedang disiapkan. Kamu bisa coba kelas atau pelajaran lain dulu ya!</p>
                <a href="{{ route('catalog.grades', [$subject, $level]) }}" class="inline-flex min-h-[56px] items-center justify-center rounded-2xl bg-brand px-8 py-3 text-lg font-extrabold text-white">
                    Pilih Kelas Lain
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                @foreach ($examSets as $examSet)
                    <article class="flex flex-col justify-between rounded-3xl border-2 border-purple-100 bg-white p-6 sm:p-8 shadow-sm transition hover:border-brand hover:shadow-md">
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-brand-soft px-3.5 py-1 text-sm font-extrabold text-brand-dark">
                                    {{ $examSet->questions_count }} soal
                                </span>
                                <span class="rounded-full bg-yellow-100 px-3.5 py-1 text-sm font-extrabold text-amber-900">
                                    {{ $examSet->duration_minutes ? $examSet->duration_minutes . ' menit' : 'Tanpa batas waktu' }}
                                </span>
                                <span class="rounded-full bg-purple-50 px-3.5 py-1 text-sm font-bold text-ink/80">
                                    KKM {{ $examSet->pass_score }}
                                </span>
                            </div>

                            <h2 class="text-2xl font-black text-brand-dark">
                                {{ $examSet->title }}
                            </h2>

                            @if ($examSet->description)
                                <p class="text-base leading-relaxed text-ink/75">
                                    {{ $examSet->description }}
                                </p>
                            @endif
                        </div>

                        <a href="{{ route('exam.intro', $examSet) }}"
                           class="mt-6 inline-flex min-h-[56px] w-full items-center justify-center gap-2 rounded-2xl bg-brand px-6 py-3.5 text-lg font-extrabold text-white shadow-sm hover:bg-brand-dark transition">
                            <span>Buka Paket Soal</span>
                            <x-heroicon-o-arrow-right class="h-5 w-5 shrink-0" aria-hidden="true" />
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
