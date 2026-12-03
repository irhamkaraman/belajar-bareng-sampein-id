@php
    $subjectListSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'Daftar Mata Pelajaran SD dan SMP di Sampein',
        'numberOfItems' => $subjects->count(),
        'itemListElement' => $subjects->values()->map(fn ($subject, $idx) => [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'name' => $subject->name,
            'url' => route('catalog.levels', $subject),
        ])->all(),
    ];
@endphp
<x-layouts.app title="Latihan Soal SD & SMP Gratis" description="Sampein adalah platform latihan soal online gratis tanpa login untuk siswa SD (Kelas 1-6) dan SMP (Kelas 7-9). Tersedia soal pilihan ganda dan esai dengan nilai langsung serta pembahasan lengkap.">
    @push('structured-data')
        <script type="application/ld+json">{!! json_encode($subjectListSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <section class="bg-brand-soft border-b border-purple-100">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14">
            <div class="max-w-3xl space-y-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-accent/90 px-4 py-1.5 text-sm font-extrabold text-ink shadow-xs">
                    <x-heroicon-s-star class="h-4 w-4 text-ink shrink-0" aria-hidden="true" />
                    <span>Gratis tanpa login | SD &amp; SMP</span>
                </span>
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-brand-dark leading-tight">
                    Belajar bareng, sampai bisa.
                </h1>
                <p class="text-lg sm:text-xl leading-relaxed text-ink/85">
                    Pilih pelajaran favoritmu di bawah ini, kerjakan latihan soal pilihan ganda dan esai, lalu langsung lihat nilai dan pembahasannya!
                </p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-2xl sm:text-3xl font-black text-brand-dark">
                Pilih Mata Pelajaran
            </h2>
            @if ($totalExamSets > 0)
                <p class="text-sm font-bold text-ink/65">
                    {{ $totalExamSets }} paket latihan tersedia ({{ $totalQuestions }} soal aktif)
                </p>
            @endif
        </div>

        @if ($subjects->isEmpty())
            <div class="rounded-3xl border-2 border-dashed border-purple-200 bg-brand-soft/50 p-10 text-center">
                <p class="text-xl font-bold text-brand-dark">Belum ada mata pelajaran tersedia.</p>
                <p class="mt-2 text-base text-ink/70">Admin sedang menyiapkan soal-soal seru untukmu. Cek lagi sebentar lagi ya!</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($subjects as $subject)
                    @php
                        $hasValidColor = is_string($subject->color) && preg_match('/^#[0-9A-Fa-f]{6}$/', $subject->color) === 1;
                    @endphp
                    <a href="{{ route('catalog.levels', $subject) }}"
                       class="group flex flex-col justify-between rounded-3xl border-2 border-purple-100 bg-white p-6 sm:p-7 shadow-sm transition hover:-translate-y-0.5 hover:border-brand hover:shadow-md active:scale-[0.99]">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-3">
                                <div
                                    class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-soft"
                                    @if ($hasValidColor)
                                        style="background-color: {{ $subject->color }}1A;"
                                    @endif
                                >
                                    <x-subject-icon :name="$subject->icon" :color="$hasValidColor ? $subject->color : null" class="h-9 w-9" />
                                </div>
                                <span class="rounded-full bg-brand-soft px-3.5 py-1 text-sm font-extrabold text-brand">
                                    {{ $subject->published_exam_sets_count }} paket soal
                                </span>
                            </div>

                            <h3 class="text-2xl font-black text-brand-dark group-hover:text-brand transition">
                                {{ $subject->name }}
                            </h3>

                            @if ($subject->description)
                                <p class="text-base leading-relaxed text-ink/75">
                                    {{ $subject->description }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-6 inline-flex min-h-[56px] w-full items-center justify-center gap-2 rounded-2xl bg-brand-soft px-5 py-3 text-lg font-extrabold text-brand-dark group-hover:bg-brand group-hover:text-white transition">
                            <span>Pilih Tingkatan</span>
                            <x-heroicon-o-arrow-right class="h-5 w-5 shrink-0" aria-hidden="true" />
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- GEO & Informational Overview Section (SSR for search engines & AI agents) --}}
    <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6" aria-labelledby="tentang-sampein-heading">
        <div class="rounded-3xl border-2 border-purple-100 bg-brand-soft/40 p-6 sm:p-10 space-y-8">
            <div class="space-y-3">
                <h2 id="tentang-sampein-heading" class="text-2xl sm:text-3xl font-black text-brand-dark">
                    Apa Itu Sampein (sampein.id)?
                </h2>
                <p class="text-base sm:text-lg leading-relaxed text-ink/85">
                    <strong>Sampein</strong> adalah platform latihan soal online gratis berbahasa Indonesia untuk siswa Sekolah Dasar (SD Kelas 1 sampai 6) dan Sekolah Menengah Pertama (SMP Kelas 7 sampai 9). Pengunjung dapat langsung berlatih soal pilihan ganda dan esai tanpa perlu membuat akun atau login, mendapatkan nilai otomatis setelah selesai, serta mempelajari pembahasan tiap soal secara lengkap.
                </p>
                @if ($latestUpdatedAt)
                    <p class="text-sm font-semibold text-ink/60">
                        Bank soal diperbarui terakhir:
                        <time datetime="{{ $latestUpdatedAt }}">{{ \Carbon\Carbon::parse($latestUpdatedAt)->translatedFormat('d F Y') }}</time>
                    </p>
                @endif
            </div>

            <div class="overflow-x-auto rounded-2xl border border-purple-200 bg-white">
                <table class="w-full text-left text-base">
                    <thead class="bg-brand-soft text-brand-dark">
                        <tr>
                            <th class="px-5 py-3.5 font-extrabold">Jenjang</th>
                            <th class="px-5 py-3.5 font-extrabold">Cakupan Kelas</th>
                            <th class="px-5 py-3.5 font-extrabold">Format Soal</th>
                            <th class="px-5 py-3.5 font-extrabold">Akses &amp; Penilaian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-purple-100 text-ink/85">
                        <tr>
                            <td class="px-5 py-3.5 font-bold text-brand-dark">SD (Sekolah Dasar)</td>
                            <td class="px-5 py-3.5">Kelas 1, 2, 3, 4, 5, dan 6</td>
                            <td class="px-5 py-3.5">Pilihan Ganda &amp; Esai</td>
                            <td class="px-5 py-3.5">Gratis tanpa login, skor langsung</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-bold text-brand-dark">SMP (Sekolah Menengah Pertama)</td>
                            <td class="px-5 py-3.5">Kelas 7, 8, dan 9</td>
                            <td class="px-5 py-3.5">Pilihan Ganda &amp; Esai</td>
                            <td class="px-5 py-3.5">Gratis tanpa login, skor langsung</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="rounded-2xl bg-white p-6 border border-purple-100 space-y-2">
                    <h3 class="text-xl font-black text-brand-dark">Bagaimana Cara Mengerjakan Soal di Sampein?</h3>
                    <p class="text-base leading-relaxed text-ink/80">
                        Pilih mata pelajaran yang ingin dipelajari, tentukan tingkatan SD atau SMP, pilih kelas, lalu buka paket soal yang tersedia. Setelah menekan tombol Mulai, kamu bisa mengerjakan soal satu per satu, melihat sisa waktu, dan langsung mendapatkan skor serta status kelulusan sesuai KKM.
                    </p>
                </div>
                <div class="rounded-2xl bg-white p-6 border border-purple-100 space-y-2">
                    <h3 class="text-xl font-black text-brand-dark">Bagaimana Soal Esai Dinilai Otomatis?</h3>
                    <p class="text-base leading-relaxed text-ink/80">
                        Jawaban esai siswa dinormalisasi (huruf kecil dan tanpa tanda baca) lalu dicocokkan dengan kata kunci berbobot yang disusun admin. Poin diberikan secara proporsional sesuai rasio kata kunci yang terpenuhi, dan jawaban idealnya ditampilkan di halaman pembahasan.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
