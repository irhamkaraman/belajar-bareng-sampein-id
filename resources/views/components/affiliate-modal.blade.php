@php
    $linkCount = $displayLinks->count();
    $gridColsClass = match (true) {
        $linkCount <= 1 => 'grid-cols-1 max-w-md mx-auto',
        $linkCount === 2 => 'grid-cols-1 sm:grid-cols-2 max-w-3xl mx-auto',
        default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
    };
@endphp

<div
    x-data="{
        modalId: @js($id),
        initialCountdown: {{ (int) $resolvedCountdown }},
        countdown: {{ (int) $resolvedCountdown }},
        clickedAd: false,
        completed: false,
        open: false,
        timerHandle: null,
        continueFormId: @js($continueFormId),
        continueUrl: @js($continueUrl),
        unlockUrl: @js($unlockUrl),

        canSkip() {
            return this.clickedAd || this.countdown <= 0;
        },

        stopTimer() {
            if (this.timerHandle !== null) {
                clearInterval(this.timerHandle);
                this.timerHandle = null;
            }
        },

        openModal() {
            this.stopTimer();
            this.countdown = this.initialCountdown;
            this.clickedAd = false;
            this.completed = false;
            this.open = true;

            this.timerHandle = setInterval(() => {
                if (this.countdown > 0) {
                    this.countdown--;
                }
                if (this.countdown <= 0) {
                    this.stopTimer();
                }
            }, 1000);
        },

        handleAdClick() {
            this.clickedAd = true;
            this.stopTimer();
            setTimeout(() => {
                this.complete();
            }, 150);
        },

        complete() {
            if (this.completed) {
                return;
            }

            this.completed = true;
            this.stopTimer();
            this.open = false;

            window.dispatchEvent(new CustomEvent('affiliate-modal-completed', {
                detail: { id: this.modalId }
            }));

            if (this.continueFormId) {
                const form = document.getElementById(this.continueFormId);
                if (form && !form.dataset.submitting) {
                    form.dataset.submitting = '1';
                    form.submit();
                }
                return;
            }

            if (this.unlockUrl) {
                const unlockForm = document.getElementById(this.modalId + '-unlock-form');
                if (unlockForm && !unlockForm.dataset.submitting) {
                    unlockForm.dataset.submitting = '1';
                    unlockForm.submit();
                }
                return;
            }

            if (this.continueUrl) {
                window.location.href = this.continueUrl;
            }
        }
    }"
    @open-affiliate-modal.window="if ($event.detail && $event.detail.id === modalId) { openModal(); }"
    @keydown.escape.window="if (open && canSkip()) { complete(); }"
>
    @if ($unlockUrl)
        <form id="{{ $id }}-unlock-form" method="POST" action="{{ $unlockUrl }}" class="hidden">
            @csrf
        </form>
    @endif

    <div
        x-show="open"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $id }}-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-ink/70 p-3 sm:p-6 backdrop-blur-xs"
    >
        <div class="relative flex max-h-[92vh] w-full max-w-5xl flex-col overflow-hidden rounded-3xl border-2 border-purple-200 bg-white shadow-2xl">
            {{-- Header & Top-Right Countdown/Skip Control --}}
            <div class="flex items-start justify-between gap-4 border-b border-purple-100 bg-brand-soft/70 px-5 py-4 sm:px-7 sm:py-5">
                <div class="space-y-1.5 pr-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-accent px-3 py-0.5 text-xs font-black uppercase tracking-wide text-ink">
                        <x-heroicon-o-sparkles class="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                        <span>Rekomendasi Belajar</span>
                    </span>
                    <h2 id="{{ $id }}-title" class="text-xl sm:text-2xl font-black text-brand-dark leading-tight">
                        {{ $heading }}
                    </h2>
                    <p class="text-sm sm:text-base text-ink/80">
                        {{ $subtitle }}
                    </p>
                </div>

                <div class="shrink-0 pt-0.5">
                    <button
                        type="button"
                        disabled
                        aria-disabled="true"
                        x-show="!canSkip()"
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full border-2 border-purple-200 bg-white px-4 py-2 text-sm font-extrabold text-brand-dark/70 cursor-not-allowed whitespace-nowrap"
                    >
                        <x-heroicon-o-clock class="h-4 w-4 shrink-0 text-brand" aria-hidden="true" />
                        <span>Tunggu <span x-text="countdown"></span>d</span>
                    </button>

                    <button
                        type="button"
                        x-show="canSkip()"
                        x-cloak
                        @click="complete()"
                        aria-label="Lewati iklan"
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full bg-brand px-4 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-brand-dark cursor-pointer whitespace-nowrap"
                    >
                        <span>{{ $skipLabel }}</span>
                        <x-heroicon-o-x-mark class="h-4 w-4 shrink-0" aria-hidden="true" />
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div class="overflow-y-auto p-5 sm:p-7 space-y-5">
                <div class="grid gap-4 {{ $gridColsClass }}">
                    @foreach ($displayLinks as $link)
                        @php
                            $goUrl = route('affiliate.go', array_filter([
                                'affiliateLink' => $link,
                                'attempt' => $attempt?->uuid,
                                'no_unlock' => $unlockOnAdClick ? null : 1,
                            ]));
                            $platformValue = $link->platform instanceof \App\Enums\AffiliatePlatform
                                ? $link->platform->value
                                : (string) $link->platform;
                            $platformLabel = $link->platform instanceof \App\Enums\AffiliatePlatform
                                ? $link->platform->label()
                                : (string) $link->platform;
                            $platformBannerClass = match ($platformValue) {
                                'shopee' => 'from-orange-500 to-amber-500 text-white',
                                'tiktok' => 'from-zinc-900 to-purple-900 text-white',
                                'tokopedia' => 'from-emerald-600 to-teal-500 text-white',
                                'lazada' => 'from-blue-600 to-indigo-700 text-white',
                                default => 'from-brand-dark to-brand text-white',
                            };
                            $hostDomain = parse_url($link->web_url, PHP_URL_HOST) ?: 'sampein.id';
                        @endphp

                        <article class="flex flex-col justify-between gap-4 rounded-2xl border-2 border-purple-100 bg-white p-4 sm:p-5 shadow-xs transition hover:border-brand hover:shadow-md">
                            <div class="space-y-3">
                                @if ($link->image_path)
                                    <div class="aspect-video overflow-hidden rounded-xl border border-purple-100 bg-brand-soft/40">
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::url($link->image_path) }}"
                                            alt="{{ $link->title }}"
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                        >
                                    </div>
                                @else
                                    <div class="aspect-video flex flex-col justify-between overflow-hidden rounded-xl bg-gradient-to-br {{ $platformBannerClass }} p-4">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-extrabold tracking-wide backdrop-blur-xs">
                                                {{ $platformLabel }}
                                            </span>
                                            <span class="rounded-full bg-black/20 px-2.5 py-0.5 text-xs font-semibold">
                                                {{ $hostDomain }}
                                            </span>
                                        </div>
                                        <p class="line-clamp-2 text-base font-black leading-snug">
                                            {{ $link->title }}
                                        </p>
                                    </div>
                                @endif

                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex items-center rounded-full bg-brand-soft px-3 py-1 text-xs font-extrabold text-brand-dark">
                                        {{ $platformLabel }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-[11px] font-extrabold uppercase tracking-wide text-amber-900">
                                        Iklan/Afiliasi
                                    </span>
                                </div>

                                <h3 class="text-lg font-extrabold leading-snug text-brand-dark">
                                    {{ $link->title }}
                                </h3>

                                @if ($link->description)
                                    <p class="text-sm leading-relaxed text-ink/80">
                                        {{ $link->description }}
                                    </p>
                                @endif
                            </div>

                            <a
                                href="{{ $goUrl }}"
                                target="_blank"
                                rel="nofollow sponsored noopener"
                                @click="handleAdClick()"
                                class="inline-flex min-h-[50px] w-full items-center justify-center gap-2 rounded-xl bg-brand px-5 py-3 text-center text-base font-extrabold text-white shadow-sm transition hover:bg-brand-dark active:scale-[0.99]"
                            >
                                <span>{{ $link->button_text ?: 'Cek Sekarang' }}</span>
                                <x-heroicon-o-arrow-top-right-on-square class="h-5 w-5 shrink-0" aria-hidden="true" />
                            </a>
                        </article>
                    @endforeach
                </div>

                <p class="text-center text-xs sm:text-sm font-semibold text-ink/60">
                    Klik salah satu rekomendasi di atas untuk langsung lanjut, atau tunggu hitung mundur selesai untuk menekan tombol Lewati.
                </p>
            </div>
        </div>
    </div>
</div>
