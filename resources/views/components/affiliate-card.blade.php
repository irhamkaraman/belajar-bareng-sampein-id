@props([
    'link',
    'attempt' => null,
    'onClickCallback' => null,
])

@php
    $goUrl = route('affiliate.go', array_filter([
        'affiliateLink' => $link,
        'attempt' => $attempt?->uuid,
    ]));
    $platformLabel = $link->platform instanceof \App\Enums\AffiliatePlatform
        ? $link->platform->label()
        : (string) $link->platform;
@endphp

<article class="flex flex-col justify-between gap-5 rounded-3xl border-2 border-purple-200 bg-white p-6 shadow-sm transition hover:border-brand hover:shadow-md">
    <div class="space-y-4">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex items-center rounded-full bg-brand-soft px-3.5 py-1 text-sm font-extrabold text-brand-dark">
                {{ $platformLabel }}
            </span>
            <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold uppercase tracking-wide text-amber-900">
                Iklan/Afiliasi
            </span>
        </div>

        @if ($link->image_path)
            <div class="overflow-hidden rounded-2xl border border-purple-100 bg-brand-soft/40">
                <img src="{{ \Illuminate\Support\Facades\Storage::url($link->image_path) }}"
                     alt="{{ $link->title }}"
                     class="h-44 w-full object-cover">
            </div>
        @endif

        <h3 class="text-xl font-extrabold leading-snug text-brand-dark">
            {{ $link->title }}
        </h3>

        @if ($link->description)
            <p class="text-base leading-relaxed text-ink/80">
                {{ $link->description }}
            </p>
        @endif
    </div>

    <a href="{{ $goUrl }}"
       target="_blank"
       rel="nofollow sponsored noopener"
       @if ($onClickCallback)
           @click="{{ $onClickCallback }}"
       @endif
       class="inline-flex min-h-[56px] w-full items-center justify-center gap-2 rounded-2xl bg-brand px-6 py-3.5 text-center text-lg font-extrabold text-white shadow-sm transition hover:bg-brand-dark active:scale-[0.99]">
        <span>{{ $link->button_text ?: 'Cek Sekarang' }}</span>
        <x-heroicon-o-arrow-top-right-on-square class="h-5 w-5 shrink-0" aria-hidden="true" />
    </a>
</article>
