@php
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $subject->name, 'item' => route('catalog.levels', $subject)],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $level->name, 'item' => route('catalog.grades', [$subject, $level])],
        ],
    ];
    $collectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => "Latihan Soal {$subject->name} Tingkat {$level->name}",
        'description' => "Pilih kelas di tingkat {$level->name} untuk berlatih soal {$subject->name} gratis dengan pembahasan lengkap.",
        'url' => route('catalog.grades', [$subject, $level]),
        'inLanguage' => 'id',
    ];
@endphp
<x-layouts.app :title="$subject->name . ' ' . $level->name . ' - Pilih Kelas'" :description="'Pilih kelas untuk latihan soal ' . $subject->name . ' tingkat ' . $level->name . ' gratis di Sampein.'">
    @push('structured-data')
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        <x-breadcrumb
            :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => $subject->name, 'url' => route('catalog.levels', $subject)],
                ['label' => $level->name],
            ]"
            :back-url="route('catalog.levels', $subject)"
            back-label="Ganti Tingkatan"
        />

        <div class="mb-8 rounded-3xl bg-brand-soft p-6 sm:p-8 border border-purple-100">
            <h1 class="text-3xl sm:text-4xl font-black text-brand-dark">
                {{ $subject->name }} | Tingkat {{ $level->name }}
            </h1>
            <p class="mt-2 text-lg text-ink/80">Pilih kelasmu di bawah ini untuk melihat paket soal latihan.</p>
        </div>

        @if ($grades->isEmpty())
            <div class="rounded-3xl border-2 border-dashed border-purple-200 bg-brand-soft/50 p-10 text-center space-y-4">
                <p class="text-2xl font-black text-brand-dark">Belum ada kelas tersedia</p>
                <p class="text-lg text-ink/75">Yuk coba pilih tingkatan atau mata pelajaran lain dulu!</p>
                <a href="{{ route('catalog.levels', $subject) }}" class="inline-flex min-h-[56px] items-center justify-center rounded-2xl bg-brand px-8 py-3 text-lg font-extrabold text-white">
                    Kembali
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($grades as $grade)
                    <a href="{{ route('catalog.exam-sets', [$subject, $level, $grade]) }}"
                       class="group flex flex-col justify-between rounded-3xl border-2 border-purple-100 bg-white p-6 sm:p-7 shadow-sm transition hover:-translate-y-0.5 hover:border-brand hover:shadow-md">
                        <div class="space-y-2">
                            <span class="inline-flex items-center rounded-full bg-brand-soft px-3.5 py-1 text-sm font-extrabold text-brand">
                                {{ $grade->published_exam_sets_count }} paket soal
                            </span>
                            <h2 class="text-2xl sm:text-3xl font-black text-brand-dark group-hover:text-brand transition">
                                {{ $grade->name }}
                            </h2>
                            <p class="text-base text-ink/70">{{ $subject->name }} | {{ $level->name }}</p>
                        </div>

                        <div class="mt-6 inline-flex min-h-[56px] w-full items-center justify-center gap-2 rounded-2xl bg-brand-soft px-5 py-3 text-lg font-extrabold text-brand-dark group-hover:bg-brand group-hover:text-white transition">
                            <span>Lihat Daftar Soal</span>
                            <x-heroicon-o-arrow-right class="h-5 w-5 shrink-0" aria-hidden="true" />
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
