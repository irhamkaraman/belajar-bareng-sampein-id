<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class AffiliateMetaService
{
    /**
     * Fetch og:image or twitter:image URL from a public webpage URL.
     */
    public function fetchOgImage(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $url = trim($url);
        if (! $this->isPublicHttpUrl($url)) {
            return null;
        }

        try {
            $response = Http::timeout(4)
                ->connectTimeout(3)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; SampeinBot/1.0; +https://sampein.id)',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])
                ->get($url);

            if (! $response->successful()) {
                return null;
            }

            $html = substr($response->body(), 0, 262144);
            if ($html === '') {
                return null;
            }

            $candidate = $this->extractImageFromHtml($html);
            if ($candidate === null) {
                return null;
            }

            $resolved = $this->resolveUrl($candidate, $url);

            return ($resolved !== null && $this->isPublicHttpUrl($resolved)) ? $resolved : null;
        } catch (Throwable) {
            return null;
        }
    }

    public function extractImageFromHtml(string $html): ?string
    {
        $patterns = [
            '/<meta[^>]+property=["\']og:image(?::secure_url)?["\'][^>]+content=["\']([^"\']+)["\']/i',
            '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image(?::secure_url)?["\']/i',
            '/<meta[^>]+name=["\']twitter:image(?::src)?["\'][^>]+content=["\']([^"\']+)["\']/i',
            '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+name=["\']twitter:image(?::src)?["\']/i',
            '/<link[^>]+rel=["\']image_src["\'][^>]+href=["\']([^"\']+)["\']/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $html, $matches) === 1 && ! empty($matches[1])) {
                return html_entity_decode(trim($matches[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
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

        return true;
    }
}
