<?php

namespace App\Services;

class DeviceDetector
{
    /**
     * @return array{device: string, platform_os: string}
     */
    public function detect(?string $userAgent): array
    {
        $ua = strtolower($userAgent ?? '');

        if ($ua === '') {
            return ['device' => 'desktop', 'platform_os' => 'other'];
        }

        $isAndroid = str_contains($ua, 'android');
        $isIos = str_contains($ua, 'iphone') || str_contains($ua, 'ipad') || str_contains($ua, 'ipod');
        $isMobileUa = $isAndroid
            || $isIos
            || str_contains($ua, 'mobile')
            || str_contains($ua, 'opera mini')
            || str_contains($ua, 'windows phone');

        $platformOs = match (true) {
            $isAndroid => 'android',
            $isIos => 'ios',
            default => 'other',
        };

        return [
            'device' => $isMobileUa ? 'mobile' : 'desktop',
            'platform_os' => $platformOs,
        ];
    }

    public function isSafeWebUrl(?string $url): bool
    {
        if (! is_string($url) || trim($url) === '') {
            return false;
        }

        $scheme = strtolower((string) parse_url(trim($url), PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }

    public function isSafeDeepLink(?string $url): bool
    {
        if (! is_string($url) || trim($url) === '') {
            return false;
        }

        $scheme = strtolower((string) parse_url(trim($url), PHP_URL_SCHEME));
        if ($scheme === '') {
            return false;
        }

        $allowedSchemes = [
            'http',
            'https',
            'intent',
            'shopeeid',
            'shopee',
            'snssdk1233',
            'tiktok',
            'tokopedia',
            'lazada',
        ];

        return in_array($scheme, $allowedSchemes, true);
    }
}
