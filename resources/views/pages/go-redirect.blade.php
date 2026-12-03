<x-layouts.app title="Membuka Aplikasi..." :noindex="true">
    <div class="mx-auto max-w-xl px-4 py-16 text-center space-y-6">
        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-brand-soft">
            <x-heroicon-o-rocket-launch class="h-10 w-10 text-brand" aria-hidden="true" />
        </div>
        <h1 class="text-2xl sm:text-3xl font-black text-brand-dark">
            Sedang membuka {{ $affiliateLink->title }}...
        </h1>
        <p class="text-lg text-ink/80">
            Jika aplikasi tidak terbuka otomatis dalam beberapa detik, klik tombol di bawah ini.
        </p>
        <a href="{{ $webUrl }}"
           rel="nofollow sponsored noopener"
           class="inline-flex min-h-[56px] w-full items-center justify-center gap-2 rounded-2xl bg-brand px-8 py-4 text-lg font-extrabold text-white shadow-sm hover:bg-brand-dark transition">
            <span>Lanjutkan ke Browser</span>
            <x-heroicon-o-arrow-right class="h-5 w-5 shrink-0" aria-hidden="true" />
        </a>
    </div>

    <script>
        (function () {
            var deepLink = {!! json_encode($deepLinkUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!};
            var webUrl = {!! json_encode($webUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!};
            var timeoutMs = {{ (int) $timeoutMs }};
            var appOpened = false;

            function markOpened() {
                appOpened = true;
            }

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) markOpened();
            });
            window.addEventListener('pagehide', markOpened);
            window.addEventListener('blur', markOpened);

            var timer = setTimeout(function () {
                if (!appOpened) {
                    window.location.replace(webUrl);
                }
            }, timeoutMs);

            window.addEventListener('pagehide', function () {
                clearTimeout(timer);
            });

            window.location.href = deepLink;
        })();
    </script>
</x-layouts.app>
