@php
    $isCountdown = $unlockMode === \App\Enums\AffiliateUnlockMode::AfterCountdown->value;
@endphp
<x-layouts.app title="Buka Pembahasan Soal" :noindex="true">
    <div
        x-data="{
            clicked: false,
            countdown: {{ (int) $countdownSeconds }},
            unlocked: false,
            init() {
                @if ($isCountdown)
                    const timer = setInterval(() => {
                        if (this.countdown > 0) {
                            this.countdown--;
                        }
                        if (this.countdown <= 0) {
                            clearInterval(timer);
                            this.unlocked = true;
                        }
                    }, 1000);
                @endif
            },
            handleAffiliateClick() {
                this.clicked = true;
                this.unlocked = true;
            }
        }"
        x-init="init()"
        class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10 space-y-8"
    >
        <x-breadcrumb
            :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => $examSet->subject->name, 'url' => route('catalog.levels', $examSet->subject)],
                ['label' => 'Hasil', 'url' => route('attempt.result', $attempt)],
                ['label' => 'Pembahasan'],
            ]"
            :back-url="route('attempt.result', $attempt)"
            back-label="Kembali ke Hasil"
        />

        <div class="rounded-3xl bg-brand-soft border-2 border-purple-200 p-6 sm:p-8 text-center space-y-3">
            <span class="inline-flex items-center gap-2 rounded-full bg-accent px-4 py-1 text-sm font-black text-ink">
                🔓 Satu Langkah Lagi
            </span>
            <h1 class="text-3xl sm:text-4xl font-black text-brand-dark">
                Rekomendasi Teman Belajar untuk Kamu!
            </h1>
            @if ($isCountdown)
                <p class="mx-auto max-w-2xl text-lg text-ink/80">
                    Pembahasan lengkap akan terbuka otomatis setelah hitung mundur selesai. Yuk cek perlengkapan belajar pilihan di bawah sambil menunggu!
                </p>
            @else
                <p class="mx-auto max-w-2xl text-lg text-ink/80">
                    Klik salah satu rekomendasi produk belajar di bawah ini untuk langsung membuka pembahasan lengkap soalmu. Gratis!
                </p>
            @endif
        </div>

        @if ($affiliateLinks->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($affiliateLinks as $link)
                    <x-affiliate-card
                        :link="$link"
                        :attempt="$attempt"
                        on-click-callback="handleAffiliateClick()"
                    />
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border-2 border-purple-100 bg-white p-8 text-center">
                <p class="text-lg font-bold text-brand-dark">Belum ada promo aktif saat ini.</p>
            </div>
        @endif

        <div class="rounded-3xl border-2 border-purple-200 bg-white p-6 sm:p-8 text-center space-y-4">
            @if ($isCountdown)
                <form method="POST" action="{{ route('attempt.unlock', $attempt) }}">
                    @csrf
                    <button
                        type="submit"
                        :disabled="!unlocked"
                        class="inline-flex min-h-[60px] w-full sm:w-auto items-center justify-center gap-2 rounded-2xl px-10 py-4 text-xl font-black transition"
                        :class="unlocked
                            ? 'bg-brand text-white hover:bg-brand-dark cursor-pointer shadow-md'
                            : 'bg-gray-200 text-gray-500 cursor-not-allowed'"
                    >
                        <span x-show="!unlocked">Tunggu <span x-text="countdown"></span> detik...</span>
                        <span x-show="unlocked" x-cloak>Lanjut ke Pembahasan →</span>
                    </button>
                </form>
            @else
                <div x-show="clicked" x-cloak class="space-y-3">
                    <p class="text-lg font-bold text-green-700">Terima kasih! Pembahasanmu sudah terbuka 🎉</p>
                    <a href="{{ route('attempt.explanation', $attempt) }}"
                       class="inline-flex min-h-[60px] w-full sm:w-auto items-center justify-center gap-2 rounded-2xl bg-brand px-10 py-4 text-xl font-black text-white shadow-md hover:bg-brand-dark transition">
                        Buka Pembahasan Sekarang →
                    </a>
                </div>

                <div x-show="!clicked" class="text-base font-bold text-ink/70">
                    Klik tombol pada salah satu kartu rekomendasi di atas untuk membuka pembahasan.
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
