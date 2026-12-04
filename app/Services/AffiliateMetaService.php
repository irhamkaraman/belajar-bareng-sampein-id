<?php

namespace App\Services;

use App\Enums\AffiliatePlatform;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class AffiliateMetaService
{
    private const MAX_HTML_BYTES = 524288;

    /**
     * Fetch metadata (title, description, image, platform, CTA, deep links) using a multi-layer pipeline:
     * 1) Direct HTML + redirect/meta-refresh resolution (IPv4-forced, platform-tuned User-Agents)
     * 2) Official oEmbed endpoints (TikTok, YouTube)
     * 3) Public link-preview proxy (Microlink) for Cloudflare/WAF-protected hosts
     * 4) Intelligent URL slug / domain synthesis fallback so form never fails silently
     *
     * @return array{
     *     resolved_url: ?string,
     *     title: ?string,
     *     description: ?string,
     *     image_url: ?string,
     *     platform: string,
     *     button_text: string,
     *     android_url: ?string,
     *     ios_url: ?string,
     *     source: string,
     * }
     */
    public function fetchMetadata(?string $url): array
    {
        $initialPlatform = $this->detectPlatform($url);
        $fallbackResult = [
            'resolved_url' => null,
            'title' => null,
            'description' => null,
            'image_url' => null,
            'platform' => $initialPlatform->value,
            'button_text' => $this->defaultButtonText($initialPlatform),
            'android_url' => null,
            'ios_url' => null,
            'source' => 'none',
        ];

        if (! is_string($url) || trim($url) === '') {
            return $fallbackResult;
        }

        $url = trim($url);
        if (! $this->isPublicHttpUrl($url)) {
            return $fallbackResult;
        }

        $resolvedUrl = $url;
        $title = null;
        $description = null;
        $imageUrl = null;
        $androidUrl = null;
        $iosUrl = null;
        $source = 'none';

        // Layer 1: Direct HTTP fetch with platform-tuned User-Agents + IPv4 force + redirect/meta-refresh tracking
        $direct = $this->fetchViaDirectHttp($url, $initialPlatform);
        if ($direct['resolved_url'] !== null) {
            $resolvedUrl = $direct['resolved_url'];
        }
        if ($direct['title'] !== null || $direct['image_url'] !== null || $direct['description'] !== null) {
            $title = $direct['title'];
            $description = $direct['description'];
            $imageUrl = $direct['image_url'];
            $androidUrl = $direct['android_url'];
            $iosUrl = $direct['ios_url'];
            $source = 'direct';
        }

        $detectedPlatform = $this->detectPlatform($resolvedUrl);
        if ($detectedPlatform === AffiliatePlatform::Other && $initialPlatform !== AffiliatePlatform::Other) {
            $detectedPlatform = $initialPlatform;
        }

        // Layer 2: Official oEmbed for video/social platforms if direct HTML missed title or image
        if ($title === null || $imageUrl === null) {
            $oembed = $this->fetchViaOembed($resolvedUrl, $detectedPlatform);
            if ($oembed['title'] !== null && $title === null) {
                $title = $oembed['title'];
                $source = $source === 'none' ? 'oembed' : $source;
            }
            if ($oembed['description'] !== null && $description === null) {
                $description = $oembed['description'];
            }
            if ($oembed['image_url'] !== null && $imageUrl === null) {
                $imageUrl = $oembed['image_url'];
                $source = $source === 'none' ? 'oembed' : $source;
            }
        }

        // Layer 3: Public Microlink fallback when datacenter IP hits WAF / Cloudflare / 403 / empty SPA shell
        if ($title === null && $imageUrl === null) {
            $proxy = $this->fetchViaMicrolink($resolvedUrl);
            if ($proxy['resolved_url'] !== null && $this->isPublicHttpUrl($proxy['resolved_url'])) {
                $resolvedUrl = $proxy['resolved_url'];
                $reDetected = $this->detectPlatform($resolvedUrl);
                if ($reDetected !== AffiliatePlatform::Other) {
                    $detectedPlatform = $reDetected;
                }
            }

            if ($proxy['title'] !== null || $proxy['description'] !== null || $proxy['image_url'] !== null) {
                $title = $title ?? $proxy['title'];
                $description = $description ?? $proxy['description'];
                $imageUrl = $imageUrl ?? $proxy['image_url'];
                $source = 'proxy';
            }
        }

        // Layer 4: Clean URL slug / host synthesis fallback if external site blocked all scraping
        $slugTitle = $this->deriveTitleFromUrl($resolvedUrl) ?? $this->deriveTitleFromUrl($url);
        if ($title === null || $this->isBareDomainTitle($title, $resolvedUrl)) {
            if ($slugTitle !== null) {
                $title = $slugTitle;
                if ($source === 'none') {
                    $source = 'fallback';
                }
            } elseif ($title === null) {
                $hostLabel = $this->formatPlatformOrHostLabel($detectedPlatform, $resolvedUrl);
                $title = "Promo Pilihan {$hostLabel}";
                $source = $source === 'none' ? 'fallback' : $source;
            }
        }

        if ($description === null && $title !== null) {
            $hostLabel = $this->formatPlatformOrHostLabel($detectedPlatform, $resolvedUrl);
            $description = "Rekomendasi promo di {$hostLabel}. Klik gambar untuk membuka halaman promo.";
        }

        return [
            'resolved_url' => $resolvedUrl,
            'title' => $title !== null ? Str::limit($title, 180, '') : null,
            'description' => $description !== null ? Str::limit($description, 500, '') : null,
            'image_url' => $imageUrl,
            'platform' => $detectedPlatform->value,
            'button_text' => $this->defaultButtonText($detectedPlatform),
            'android_url' => $androidUrl,
            'ios_url' => $iosUrl,
            'source' => $source,
        ];
    }

    /**
     * Fetch og:image or twitter:image URL from a public webpage URL.
     */
    public function fetchOgImage(?string $url): ?string
    {
        return $this->fetchMetadata($url)['image_url'];
    }

    /**
     * Extract OpenGraph, Twitter Card, standard HTML meta, and AppLink tags from HTML.
     *
     * @return array{
     *     title: ?string,
     *     description: ?string,
     *     image_url: ?string,
     *     android_url: ?string,
     *     ios_url: ?string,
     * }
     */
    public function extractMetadataFromHtml(string $html, ?string $baseUrl = null): array
    {
        $metaMap = $this->parseMetaTags($html);
        $linkImage = $this->parseLinkImage($html);
        $jsonLd = $this->parseJsonLdProduct($html);

        $title = $this->firstNonEmpty([
            $metaMap['og:title'] ?? null,
            $metaMap['twitter:title'] ?? null,
            $jsonLd['title'] ?? null,
            $this->parseHtmlTitle($html),
        ]);

        if ($this->isChallengePageTitle($title)) {
            $title = null;
        }

        $description = $this->firstNonEmpty([
            $metaMap['og:description'] ?? null,
            $metaMap['twitter:description'] ?? null,
            $metaMap['description'] ?? null,
            $jsonLd['description'] ?? null,
        ]);

        $rawImage = $this->firstNonEmpty([
            $metaMap['og:image:secure_url'] ?? null,
            $metaMap['og:image'] ?? null,
            $metaMap['og:image:url'] ?? null,
            $metaMap['twitter:image'] ?? null,
            $metaMap['twitter:image:src'] ?? null,
            $linkImage,
            $jsonLd['image_url'] ?? null,
        ]);

        $imageUrl = null;
        if ($rawImage !== null) {
            $candidate = $baseUrl !== null ? $this->resolveUrl($rawImage, $baseUrl) : $rawImage;
            if ($candidate !== null && ($baseUrl === null || $this->isPublicHttpUrl($candidate))) {
                $imageUrl = Str::limit($candidate, 1000, '');
            }
        }

        $androidUrl = $this->sanitizeDeepLink($this->firstNonEmpty([
            $metaMap['al:android:url'] ?? null,
        ]));

        $iosUrl = $this->sanitizeDeepLink($this->firstNonEmpty([
            $metaMap['al:ios:url'] ?? null,
        ]));

        return [
            'title' => $title !== null ? Str::limit($title, 180, '') : null,
            'description' => $description !== null ? Str::limit($description, 500, '') : null,
            'image_url' => $imageUrl,
            'android_url' => $androidUrl,
            'ios_url' => $iosUrl,
        ];
    }

    public function extractImageFromHtml(string $html): ?string
    {
        return $this->extractMetadataFromHtml($html)['image_url'];
    }

    public function detectPlatform(?string $url): AffiliatePlatform
    {
        if (! is_string($url) || trim($url) === '') {
            return AffiliatePlatform::Other;
        }

        $host = strtolower((string) parse_url(trim($url), PHP_URL_HOST));

        if ($host === '') {
            return AffiliatePlatform::Other;
        }

        if (str_contains($host, 'shopee.') || str_contains($host, 'shp.ee') || str_contains($host, 'shope.ee')) {
            return AffiliatePlatform::Shopee;
        }

        if (str_contains($host, 'tokopedia.') || str_contains($host, 'tkp.me')) {
            return AffiliatePlatform::Tokopedia;
        }

        if (str_contains($host, 'tiktok.') || str_contains($host, 'tiktokv.')) {
            return AffiliatePlatform::Tiktok;
        }

        if (str_contains($host, 'lazada.')) {
            return AffiliatePlatform::Lazada;
        }

        return AffiliatePlatform::Other;
    }

    public function defaultButtonText(AffiliatePlatform $platform): string
    {
        return match ($platform) {
            AffiliatePlatform::Shopee => 'Lihat di Shopee',
            AffiliatePlatform::Tokopedia => 'Cek di Tokopedia',
            AffiliatePlatform::Tiktok => 'Cek di TikTok Shop',
            AffiliatePlatform::Lazada => 'Lihat Promo Lazada',
            AffiliatePlatform::Other => 'Cek Sekarang',
        };
    }

    /**
     * @return array{
     *     resolved_url: ?string,
     *     title: ?string,
     *     description: ?string,
     *     image_url: ?string,
     *     android_url: ?string,
     *     ios_url: ?string,
     * }
     */
    private function fetchViaDirectHttp(string $url, AffiliatePlatform $platform): array
    {
        $empty = [
            'resolved_url' => null,
            'title' => null,
            'description' => null,
            'image_url' => null,
            'android_url' => null,
            'ios_url' => null,
        ];

        $chromeHeaders = [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8',
            'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
            'Upgrade-Insecure-Requests' => '1',
        ];

        $whatsappHeaders = [
            'User-Agent' => 'WhatsApp/2.23.20.0 A',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
        ];

        $headerProfiles = $platform === AffiliatePlatform::Tokopedia
            ? [$chromeHeaders, $whatsappHeaders]
            : [$whatsappHeaders, $chromeHeaders];

        $resolvedUrl = $url;

        foreach ($headerProfiles as $headers) {
            try {
                $response = $this->sendHttpGet($resolvedUrl, $headers);
                $redirected = $this->extractLastRedirectUrl($response->header('X-Guzzle-Redirect-History'));
                if ($redirected !== null && $this->isPublicHttpUrl($redirected)) {
                    $resolvedUrl = $redirected;
                }

                if (! $response->successful()) {
                    continue;
                }

                $html = substr($response->body(), 0, self::MAX_HTML_BYTES);
                if ($html === '') {
                    continue;
                }

                $parsed = $this->extractMetadataFromHtml($html, $resolvedUrl);

                // Follow HTML meta-refresh or lightweight JS redirect used by link shorteners
                if ($parsed['title'] === null && $parsed['image_url'] === null && strlen($html) < 20000) {
                    $clientRedirect = $this->extractClientRedirectUrl($html, $resolvedUrl);
                    if ($clientRedirect !== null && $clientRedirect !== $resolvedUrl && $this->isPublicHttpUrl($clientRedirect)) {
                        $resolvedUrl = $clientRedirect;
                        $secondResponse = $this->sendHttpGet($resolvedUrl, $headers);
                        $secondRedirect = $this->extractLastRedirectUrl($secondResponse->header('X-Guzzle-Redirect-History'));
                        if ($secondRedirect !== null && $this->isPublicHttpUrl($secondRedirect)) {
                            $resolvedUrl = $secondRedirect;
                        }
                        if ($secondResponse->successful()) {
                            $secondHtml = substr($secondResponse->body(), 0, self::MAX_HTML_BYTES);
                            if ($secondHtml !== '') {
                                $parsed = $this->extractMetadataFromHtml($secondHtml, $resolvedUrl);
                            }
                        }
                    }
                }

                if ($parsed['title'] !== null || $parsed['image_url'] !== null) {
                    return [
                        'resolved_url' => $resolvedUrl,
                        'title' => $parsed['title'],
                        'description' => $parsed['description'],
                        'image_url' => $parsed['image_url'],
                        'android_url' => $parsed['android_url'],
                        'ios_url' => $parsed['ios_url'],
                    ];
                }
            } catch (Throwable) {
                continue;
            }
        }

        $empty['resolved_url'] = $resolvedUrl;

        return $empty;
    }

    /**
     * @param  array<string, string>  $headers
     */
    private function sendHttpGet(string $url, array $headers): Response
    {
        return Http::timeout(5)
            ->connectTimeout(3)
            ->withOptions([
                'force_ip_resolve' => 'v4',
                'allow_redirects' => [
                    'max' => 6,
                    'track_redirects' => true,
                ],
            ])
            ->withHeaders($headers)
            ->get($url);
    }

    /**
     * @return array{title: ?string, description: ?string, image_url: ?string}
     */
    private function fetchViaOembed(string $url, AffiliatePlatform $platform): array
    {
        $empty = ['title' => null, 'description' => null, 'image_url' => null];
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        $oembedEndpoint = null;
        if ($platform === AffiliatePlatform::Tiktok) {
            $oembedEndpoint = 'https://www.tiktok.com/oembed';
        } elseif (str_contains($host, 'youtube.com') || str_contains($host, 'youtu.be')) {
            $oembedEndpoint = 'https://www.youtube.com/oembed';
        }

        if ($oembedEndpoint === null) {
            return $empty;
        }

        try {
            $response = Http::timeout(4)
                ->connectTimeout(2)
                ->withOptions(['force_ip_resolve' => 'v4'])
                ->get($oembedEndpoint, [
                    'url' => $url,
                    'format' => 'json',
                ]);

            if (! $response->successful()) {
                return $empty;
            }

            $data = $response->json();
            if (! is_array($data)) {
                return $empty;
            }

            $title = isset($data['title']) && is_string($data['title']) ? $this->cleanText($data['title']) : null;
            $author = isset($data['author_name']) && is_string($data['author_name']) ? $this->cleanText($data['author_name']) : null;
            $thumb = isset($data['thumbnail_url']) && is_string($data['thumbnail_url']) ? trim($data['thumbnail_url']) : null;

            return [
                'title' => $title,
                'description' => $author !== null ? "Konten dari {$author}" : null,
                'image_url' => ($thumb !== null && $this->isPublicHttpUrl($thumb)) ? Str::limit($thumb, 1000, '') : null,
            ];
        } catch (Throwable) {
            return $empty;
        }
    }

    /**
     * @return array{resolved_url: ?string, title: ?string, description: ?string, image_url: ?string}
     */
    private function fetchViaMicrolink(string $url): array
    {
        $empty = ['resolved_url' => null, 'title' => null, 'description' => null, 'image_url' => null];

        try {
            $response = Http::timeout(6)
                ->connectTimeout(3)
                ->withOptions(['force_ip_resolve' => 'v4'])
                ->get('https://api.microlink.io', ['url' => $url]);

            if (! $response->successful()) {
                return $empty;
            }

            $data = $response->json('data');
            if (! is_array($data)) {
                return $empty;
            }

            $resolved = isset($data['url']) && is_string($data['url']) ? trim($data['url']) : null;
            $title = isset($data['title']) && is_string($data['title']) ? $this->cleanText($data['title']) : null;
            if ($this->isChallengePageTitle($title)) {
                $title = null;
            }

            $description = isset($data['description']) && is_string($data['description'])
                ? $this->cleanText($data['description'])
                : null;

            $imageCandidate = null;
            if (isset($data['image']['url']) && is_string($data['image']['url'])) {
                $imageCandidate = trim($data['image']['url']);
            } elseif (isset($data['logo']['url']) && is_string($data['logo']['url'])) {
                $imageCandidate = trim($data['logo']['url']);
            }

            $imageUrl = ($imageCandidate !== null && $this->isPublicHttpUrl($imageCandidate))
                ? Str::limit($imageCandidate, 1000, '')
                : null;

            return [
                'resolved_url' => $resolved,
                'title' => $title,
                'description' => $description,
                'image_url' => $imageUrl,
            ];
        } catch (Throwable) {
            return $empty;
        }
    }

    private function deriveTitleFromUrl(string $url): ?string
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return null;
        }

        if (! empty($parts['query'])) {
            parse_str($parts['query'], $query);
            foreach (['keyword', 'q', 'query', 'search'] as $key) {
                if (! empty($query[$key]) && is_string($query[$key])) {
                    $cleaned = $this->cleanText(str_replace(['+', '-', '_'], ' ', $query[$key]));
                    if ($cleaned !== null) {
                        return Str::title($cleaned);
                    }
                }
            }
        }

        $path = trim((string) ($parts['path'] ?? ''), '/');
        if ($path === '' || strlen($path) < 3) {
            return null;
        }

        $segments = array_values(array_filter(explode('/', $path), function (string $segment): bool {
            $lower = strtolower($segment);

            return $segment !== ''
                && ! in_array($lower, ['product', 'products', 'item', 'shop', 'search', 'p', 'dp', 'video'], true)
                && preg_match('/^[a-zA-Z0-9]{6,14}$/', $segment) !== 1; // skip opaque shortlink IDs like d2bf1tiq
        }));

        if ($segments === []) {
            return null;
        }

        $candidate = (string) end($segments);
        $candidate = preg_replace('/\.html?$/i', '', $candidate) ?? $candidate;
        // Strip marketplace trailing IDs like -i.12345.67890 or -i987654-s12345
        $candidate = preg_replace('/-i\.\d+\.\d+$/i', '', $candidate) ?? $candidate;
        $candidate = preg_replace('/-i\d+(?:-s\d+)?$/i', '', $candidate) ?? $candidate;
        $candidate = urldecode(str_replace(['-', '_'], ' ', $candidate));
        $cleaned = $this->cleanText($candidate);

        if ($cleaned === null || mb_strlen($cleaned) < 4 || preg_match('/^\d+$/', $cleaned) === 1) {
            return null;
        }

        return Str::title($cleaned);
    }

    private function extractClientRedirectUrl(string $html, string $baseUrl): ?string
    {
        if (preg_match('/<meta[^>]+http-equiv=["\']?refresh["\']?[^>]+content=["\'][^"\']*url\s*=\s*([^"\';>\s]+)/i', $html, $match) === 1) {
            return $this->resolveUrl(html_entity_decode(trim($match[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'), $baseUrl);
        }

        if (preg_match('/(?:window\.)?location(?:\.href)?\s*=\s*["\'](https?:\/\/[^"\']+)["\']/i', $html, $match) === 1) {
            return trim($match[1]);
        }

        return null;
    }

    private function isChallengePageTitle(?string $title): bool
    {
        if ($title === null) {
            return false;
        }

        $lower = strtolower($title);
        foreach (['just a moment', 'attention required', 'access denied', '403 forbidden', 'verify you are human', 'robot check'] as $marker) {
            if (str_contains($lower, $marker)) {
                return true;
            }
        }

        return false;
    }

    private function isBareDomainTitle(string $title, string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $normalizedTitle = strtolower(trim($title));
        $bareHost = preg_replace('/^www\./', '', $host);

        return $normalizedTitle === $host || $normalizedTitle === $bareHost;
    }

    private function formatPlatformOrHostLabel(AffiliatePlatform $platform, string $url): string
    {
        if ($platform !== AffiliatePlatform::Other) {
            return $platform->label();
        }

        $host = (string) parse_url($url, PHP_URL_HOST);

        return $host !== '' ? preg_replace('/^www\./i', '', $host) : 'Platform Tujuan';
    }

    /**
     * @return array<string, string>
     */
    private function parseMetaTags(string $html): array
    {
        $map = [];

        if (preg_match_all('/<meta\b([^>]*)>/is', $html, $tags) === 0) {
            return $map;
        }

        foreach ($tags[1] as $attrString) {
            $attrs = $this->parseTagAttributes($attrString);
            $key = strtolower((string) ($attrs['property'] ?? $attrs['name'] ?? $attrs['itemprop'] ?? ''));
            $content = $attrs['content'] ?? '';

            if ($key !== '' && $content !== '' && ! isset($map[$key])) {
                $map[$key] = $content;
            }
        }

        return $map;
    }

    private function parseLinkImage(string $html): ?string
    {
        if (preg_match_all('/<link\b([^>]*)>/is', $html, $tags) === 0) {
            return null;
        }

        foreach ($tags[1] as $attrString) {
            $attrs = $this->parseTagAttributes($attrString);
            $rel = strtolower((string) ($attrs['rel'] ?? ''));

            if ($rel === 'image_src' && ! empty($attrs['href'])) {
                return $attrs['href'];
            }
        }

        return null;
    }

    private function parseHtmlTitle(string $html): ?string
    {
        if (preg_match('/<title\b[^>]*>(.*?)<\/title>/is', $html, $match) !== 1) {
            return null;
        }

        return $this->cleanText($match[1]);
    }

    /**
     * @return array{title: ?string, description: ?string, image_url: ?string}
     */
    private function parseJsonLdProduct(string $html): array
    {
        $empty = ['title' => null, 'description' => null, 'image_url' => null];

        if (preg_match_all('/<script\b[^>]*type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $scripts) === 0) {
            return $empty;
        }

        foreach ($scripts[1] as $rawJson) {
            $decoded = json_decode(trim($rawJson), true);
            if (! is_array($decoded)) {
                continue;
            }

            $nodes = isset($decoded[0]) && is_array($decoded[0]) ? $decoded : [$decoded];
            foreach ($nodes as $node) {
                if (! is_array($node)) {
                    continue;
                }

                $name = isset($node['name']) && is_string($node['name']) ? $this->cleanText($node['name']) : null;
                $desc = isset($node['description']) && is_string($node['description']) ? $this->cleanText($node['description']) : null;
                $img = null;

                if (isset($node['image']) && is_string($node['image'])) {
                    $img = trim($node['image']);
                } elseif (isset($node['image'][0]) && is_string($node['image'][0])) {
                    $img = trim($node['image'][0]);
                }

                if ($name !== null || $desc !== null || $img !== null) {
                    return [
                        'title' => $name,
                        'description' => $desc,
                        'image_url' => $img !== '' ? $img : null,
                    ];
                }
            }
        }

        return $empty;
    }

    /**
     * @return array<string, string>
     */
    private function parseTagAttributes(string $attrString): array
    {
        $attrs = [];

        if (preg_match_all('/([a-zA-Z0-9_:-]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'>]+))/s', $attrString, $matches, PREG_SET_ORDER) === 0) {
            return $attrs;
        }

        foreach ($matches as $match) {
            $name = strtolower($match[1]);
            $value = $match[2] !== '' ? $match[2] : ($match[3] !== '' ? $match[3] : ($match[4] ?? ''));
            $attrs[$name] = html_entity_decode(trim($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        return $attrs;
    }

    private function extractLastRedirectUrl(array|string|null $historyHeader): ?string
    {
        if (is_string($historyHeader) && trim($historyHeader) !== '') {
            $items = array_map('trim', explode(',', $historyHeader));

            return end($items) ?: null;
        }

        if (is_array($historyHeader) && $historyHeader !== []) {
            $last = end($historyHeader);

            return is_string($last) ? trim($last) : null;
        }

        return null;
    }

    /**
     * @param  array<int, ?string>  $candidates
     */
    private function firstNonEmpty(array $candidates): ?string
    {
        foreach ($candidates as $value) {
            if (! is_string($value)) {
                continue;
            }

            $cleaned = $this->cleanText($value);
            if ($cleaned !== null) {
                return $cleaned;
            }
        }

        return null;
    }

    private function cleanText(string $value): ?string
    {
        $decoded = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = preg_replace('/\s+/u', ' ', trim($decoded));

        return ($normalized !== null && $normalized !== '') ? $normalized : null;
    }

    private function sanitizeDeepLink(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $trimmed = trim($value);
        $allowedPrefixes = ['https://', 'http://', 'shopeeid://', 'tokopedia://', 'lazada://', 'snssdk1233://', 'intent://'];

        foreach ($allowedPrefixes as $prefix) {
            if (stripos($trimmed, $prefix) === 0) {
                return Str::limit($trimmed, 1000, '');
            }
        }

        return null;
    }

    private function resolveUrl(string $candidate, string $baseUrl): ?string
    {
        if (str_starts_with($candidate, '//')) {
            $scheme = parse_url($baseUrl, PHP_URL_SCHEME) ?: 'https';

            return "{$scheme}:{$candidate}";
        }

        if (preg_match('/^https?:\/\//i', $candidate) === 1) {
            return $candidate;
        }

        $parts = parse_url($baseUrl);
        if (empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $origin = $parts['scheme'].'://'.$parts['host'].(! empty($parts['port']) ? ':'.$parts['port'] : '');

        if (str_starts_with($candidate, '/')) {
            return $origin.$candidate;
        }

        return $origin.'/'.ltrim($candidate, '/');
    }

    private function isPublicHttpUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return false;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            return false;
        }

        if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        }

        return str_contains($host, '.');
    }
}
