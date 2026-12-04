<?php

namespace App\Http\Controllers;

use App\Models\AffiliateClick;
use App\Models\AffiliateLink;
use App\Models\Attempt;
use App\Models\Setting;
use App\Services\DeviceDetector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AffiliateRedirectController extends Controller
{
    public function __invoke(Request $request, AffiliateLink $affiliateLink, DeviceDetector $deviceDetector): RedirectResponse|View|Response
    {
        abort_unless($affiliateLink->is_active, 404);
        abort_unless($deviceDetector->isSafeWebUrl($affiliateLink->web_url), 404);

        $attemptUuid = $request->query('attempt');
        $attempt = null;

        if (is_string($attemptUuid) && $attemptUuid !== '') {
            $attempt = Attempt::query()->where('uuid', $attemptUuid)->first();
            if ($attempt !== null && $attempt->isFinished() && ! $request->boolean('no_unlock') && $attempt->explanation_unlocked_at === null) {
                $attempt->update(['explanation_unlocked_at' => now()]);
            }
        }

        $deviceInfo = $deviceDetector->detect($request->userAgent());

        AffiliateClick::query()->create([
            'affiliate_link_id' => $affiliateLink->id,
            'attempt_id' => $attempt?->id,
            'device' => $deviceInfo['device'],
            'platform_os' => $deviceInfo['platform_os'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referrer' => $request->headers->get('referer'),
            'created_at' => now(),
        ]);

        Cache::forget('sampein.affiliate_links.active');

        if ($deviceInfo['device'] === 'mobile') {
            $deepLinkUrl = match ($deviceInfo['platform_os']) {
                'android' => $deviceDetector->isSafeDeepLink($affiliateLink->android_url) ? $affiliateLink->android_url : null,
                'ios' => $deviceDetector->isSafeDeepLink($affiliateLink->ios_url) ? $affiliateLink->ios_url : null,
                default => null,
            };

            if ($deepLinkUrl !== null) {
                return view('pages.go-redirect', [
                    'affiliateLink' => $affiliateLink,
                    'deepLinkUrl' => $deepLinkUrl,
                    'webUrl' => $affiliateLink->web_url,
                    'timeoutMs' => max(500, Setting::getInt('affiliate_fallback_timeout_ms', 1500)),
                    'platformOs' => $deviceInfo['platform_os'],
                ]);
            }
        }

        return redirect()->away($affiliateLink->web_url);
    }
}
