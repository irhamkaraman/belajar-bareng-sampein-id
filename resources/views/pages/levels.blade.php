@php
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $subject->name, 'item' => route('catalog.levels', $subject)],
        ],
    ];
    $collectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => "Latihan Soal {$subject->name} SD dan SMP",
        'description' => "Pilih tingkatan SD atau SMP untuk latihan soal {$subject->name} gratis di Sampein.",
        'url' => route('catalog.levels', $subject),
        'inLanguage' => 'id',
    ];
@endphp
<x-layouts.app :title="$subject->name . ' - Pilih Tingkatan'" :description="'Pilih tingkatan SD atau SMP untuk latihan soal ' . $subject->name . ' gratis dengan pembahasan lengkap di Sampein.'">
    @push('structured-data')
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        <x-breadcrumb
            :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => $subject->name],
            ]"
            :back-url="route('home')"
            back-label="Kembali ke Beranda"
        />

        <div class="mb-8 rounded-3xl bg-brand-soft p-6 sm:p-8 border border-purple-100">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white shadow-xs">
                    <x-subject-icon :name="$subject->icon" class="h-9 w-9 text-brand" />
                </div>
                <div>
                    <h1 class="text-3xl sm:text-4xl font-black text-brand-dark">{{ $subject->name }}</h1>
                    <p class="mt-1 text-lg text-ink/80">Pilih tingkatan sekolahmu untuk melanjutkan.</p>
                </div>
            </div>
        </div>

        @if ($levels->isEmpty())
            <div class="rounded-3xl border-2 border-dashed border-purple-200 bg-brand-soft/50 p-10 text-center space-y-4">
                <p class="text-2xl font-black text-brand-dark">Belum ada tingkatan tersedia</p>
                <p class="text-lg text-ink/75">Maaf ya, tingkatan untuk pelajaran ini belum aktif.</p>
                <a href="{{ route('home') }}" class="inline-flex min-h-[56px] items-center justify-center rounded-2xl bg-brand px-8 py-3 text-lg font-extrabold text-white">
                    Pilih Pelajaran Lain
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                @foreach ($levels as $level)
                    <a href="{{ route('catalog.grades', [$subject, $level]) }}"
                       class="group flex flex-col justify-between rounded-3xl border-2 border-purple-100 bg-white p-7 sm:p-8 shadow-sm transition hover:-translate-y-0.5 hover:border-brand hover:shadow-md">
                        <div class="space-y-3">
                            <span class="inline-flex items-center rounded-full bg-accent/90 px-4 py-1 text-sm font-extrabold text-ink">
                                {{ $level->published_exam_sets_count }} paket soal tersedia
                            </span>
                            <h2 class="text-3xl font-black text-brand-dark group-hover:text-brand transition">
                                Tingkat {{ $level->name }}
                            </h2>
                            <p class="text-lg text-ink/75">
                                {{ $level->slug === 'sd' ? 'Untuk siswa Sekolah Dasar (Kelas 1 - 6)' : 'Untuk siswa Sekolah Menengah Pertama (Kelas 7 - 9)' }}
                            </p>
                        </div>

                        <div class="mt-6 inline-flex min-h-[56px] w-full items-center justify-center gap-2 rounded-2xl bg-brand px-6 py-3 text-lg font-extrabold text-white group-hover:bg-brand-dark transition">
                            <span>Pilih Kelas {{ $level->name }}</span>
                            <x-heroicon-o-arrow-right class="h-5 w-5 shrink-0" aria-hidden="true" />
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
