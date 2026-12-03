@props([
    'items' => [],
    'backUrl' => null,
    'backLabel' => 'Kembali',
])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-base sm:text-lg font-semibold text-ink/70">
        @foreach ($items as $index => $item)
            @if ($index > 0)
                <x-heroicon-o-chevron-right class="h-4 w-4 text-purple-400 shrink-0" aria-hidden="true" />
            @endif
            @if (!empty($item['url']) && !$loop->last)
                <a href="{{ $item['url'] }}" class="rounded-lg px-1.5 py-0.5 text-brand hover:bg-brand-soft transition">
                    {{ $item['label'] }}
                </a>
            @else
                <span class="font-extrabold text-brand-dark" aria-current="page">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </nav>

    @if ($backUrl)
        <a href="{{ $backUrl }}"
           class="inline-flex min-h-[56px] w-full sm:w-auto items-center justify-center gap-2 rounded-2xl border-2 border-purple-200 bg-white px-6 py-3 text-lg font-extrabold text-brand-dark shadow-xs hover:border-brand hover:bg-brand-soft transition">
            <x-heroicon-o-arrow-left class="h-5 w-5 shrink-0" aria-hidden="true" />
            <span>{{ $backLabel }}</span>
        </a>
    @endif
</div>
