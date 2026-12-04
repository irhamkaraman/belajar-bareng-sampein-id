@php
    $linkCount = $displayLinks->count();
    $modalWidthClass = match (true) {
        $linkCount <= 1 => 'max-w-lg',
        $linkCount === 2 => 'max-w-2xl',
        default => 'max-w-4xl',
    };
    $gridColsClass = match (true) {
        $linkCount <= 1 => 'grid-cols-1',
        $linkCount === 2 => 'grid-cols-1 sm:grid-cols-2',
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
        aria-label="{{ $heading }}"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-3 sm:p-5"
    >
        <div class="relative flex max-h-[90vh] w-full {{ $modalWidthClass }} flex-col overflow-hidden rounded-xl border border-slate-300 bg-white shadow-2xl">
            {{-- Classic Top Bar: Label & Countdown / Close Button --}}
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 bg-slate-50 px-4 py-2.5">
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Iklan/Afiliasi
                </span>

                <div class="shrink-0">
                    <button
                        type="button"
                        disabled
                        aria-disabled="true"
                        x-show="!canSkip()"
                        class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-semibold text-slate-600 cursor-not-allowed whitespace-nowrap"
                    >
                        <x-heroicon-o-clock class="h-4 w-4 shrink-0 text-slate-500" aria-hidden="true" />
                        <span>Tunggu <span x-text="countdown"></span>d</span>
                    </button>

                    <button
                        type="button"
                        x-show="canSkip()"
                        x-cloak
                        @click="complete()"
                        aria-label="Lewati iklan"
                        class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg border border-slate-700 bg-slate-800 px-3 py-1.5 text-xs sm:text-sm font-bold text-white transition hover:bg-slate-900 cursor-pointer whitespace-nowrap"
                    >
                        <span>{{ $skipLabel }}</span>
                        <x-heroicon-o-x-mark class="h-4 w-4 shrink-0" aria-hidden="true" />
                    </button>
                </div>
            </div>

            {{-- Classic Image-Only Body --}}
            <div class="overflow-y-auto bg-white p-3 sm:p-4">
                <div class="grid gap-3 {{ $gridColsClass }}">
                    @foreach ($displayLinks as $link)
                        @php
                            $goUrl = route('affiliate.go', array_filter([
                                'affiliateLink' => $link,
                                'attempt' => $attempt?->uuid,
                                'no_unlock' => $unlockOnAdClick ? null : 1,
                            ]));
                            $imageUrl = $link->resolveImageUrl();
                        @endphp

                        <a
                            href="{{ $goUrl }}"
                            target="_blank"
                            rel="nofollow sponsored noopener"
                            title="{{ $link->title }}"
                            @click="handleAdClick()"
                            x-data="{ imgFailed: {{ $imageUrl ? 'false' : 'true' }} }"
                            class="group block overflow-hidden rounded-lg border border-slate-200 bg-slate-100 transition hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-brand"
                        >
                            @if ($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $link->title }}"
                                    class="aspect-video w-full object-cover transition duration-200 group-hover:opacity-95"
                                    loading="eager"
                                    x-show="!imgFailed"
                                    x-on:error="imgFailed = true"
                                >
                            @endif

                            <div
                                x-show="imgFailed"
                                x-cloak
                                class="aspect-video flex items-center justify-center bg-slate-100 p-4 text-center text-sm font-bold text-slate-700"
                            >
                                {{ $link->title }}
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
