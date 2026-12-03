<x-layouts.app title="Latihan Soal SD & SMP Gratis">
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
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl sm:text-3xl font-black text-brand-dark">
                Pilih Mata Pelajaran
            </h2>
        </div>

        @if ($subjects->isEmpty())
            <div class="rounded-3xl border-2 border-dashed border-purple-200 bg-brand-soft/50 p-10 text-center">
                <p class="text-xl font-bold text-brand-dark">Belum ada mata pelajaran tersedia.</p>
                <p class="mt-2 text-base text-ink/70">Admin sedang menyiapkan soal-soal seru untukmu. Cek lagi sebentar lagi ya!</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($subjects as $subject)
                    <a href="{{ route('catalog.levels', $subject) }}"
                       class="group flex flex-col justify-between rounded-3xl border-2 border-purple-100 bg-white p-6 sm:p-7 shadow-sm transition hover:-translate-y-0.5 hover:border-brand hover:shadow-md active:scale-[0.99]">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-soft">
                                    <x-subject-icon :name="$subject->icon" class="h-9 w-9 text-brand" />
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
</x-layouts.app>
