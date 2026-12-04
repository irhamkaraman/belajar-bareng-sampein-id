<?php

namespace App\Services;

use App\Enums\AffiliatePlatform;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class AffiliateMetaService
{
    private const MAX_HTML_BYTES = 524288;

    /**
     * Fetch full metadata (title, description, image, platform, CTA, deep links) from a public URL.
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
        ];

        if (! is_string($url) || trim($url) === '') {
            return $fallbackResult;
        }

        $url = trim($url);
        if (! $this->isPublicHttpUrl($url)) {
            return $fallbackResult;
        }

        $userAgents = [
            'WhatsApp/2.23.20.0 A',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
        ];

        $bestParsed = null;
        $resolvedUrl = $url;

        foreach ($userAgents as $userAgent) {
            try {
                $response = Http::timeout(6)
                    ->connectTimeout(4)
                    ->withOptions([
                        'allow_redirects' => [
                            'max' => 5,
                            'track_redirects' => true,
                        ],
                    ])
                    ->withHeaders([
                        'User-Agent' => $userAgent,
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                        'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
                    ])
                    ->get($url);

                $history = $response->header('X-Guzzle-Redirect-History');
                $candidateResolvedUrl = $this->extractLastRedirectUrl($history) ?? $url;
                if ($this->isPublicHttpUrl($candidateResolvedUrl)) {
                    $resolvedUrl = $candidateResolvedUrl;
                }

                if (! $response->successful()) {
                    continue;
                }

                $html = substr($response->body(), 0, self::MAX_HTML_BYTES);
                if ($html === '') {
                    continue;
                }

                $parsed = $this->extractMetadataFromHtml($html, $resolvedUrl);
                $bestParsed = $parsed;

                if ($parsed['title'] !== null || $parsed['image_url'] !== null) {
                    break;
                }
            } catch (Throwable) {
                continue;
            }
        }

        $detectedPlatform = $this->detectPlatform($resolvedUrl);
        if ($detectedPlatform === AffiliatePlatform::Other && $initialPlatform !== AffiliatePlatform::Other) {
            $detectedPlatform = $initialPlatform;
        }

        return [
            'resolved_url' => $resolvedUrl,
            'title' => $bestParsed['title'] ?? null,
            'description' => $bestParsed['description'] ?? null,
            'image_url' => $bestParsed['image_url'] ?? null,
            'platform' => $detectedPlatform->value,
            'button_text' => $this->defaultButtonText($detectedPlatform),
            'android_url' => $bestParsed['android_url'] ?? null,
            'ios_url' => $bestParsed['ios_url'] ?? null,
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
