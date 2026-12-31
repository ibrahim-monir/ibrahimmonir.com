<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AmanatAppOpen;
use App\Models\AmanatDownload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AmanatDownloadController extends Controller
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|facebookexternalhit|facebot|preview|headless|pingdom|uptimerobot|whatsapp|telegram|discord|twitter|linkedin|embedly|quora|pinterest|semrush|ahrefs|mj12|dotbot|petalbot|bytespider|gptbot|claudebot|ccbot/i';

    /** Count (humans only) then redirect straight to the APK. No interstitial. */
    public function download(Request $request): RedirectResponse
    {
        $ua = (string) $request->userAgent();

        if ($ua !== '' && ! preg_match(self::BOT_PATTERN, $ua)) {
            AmanatDownload::incrementToday();
        }

        return redirect('/amanat/amanat.apk', 302);
    }

    /** Count one iPhone/web (PWA) app open, humans only. Returns running totals. */
    public function appOpen(Request $request): JsonResponse
    {
        $ua = (string) $request->userAgent();

        if ($ua !== '' && ! preg_match(self::BOT_PATTERN, $ua)) {
            AmanatAppOpen::incrementToday();
        }

        return response()->json([
            'total' => AmanatAppOpen::totalCount(),
            'today' => AmanatAppOpen::todayCount(),
        ]);
    }

    /** Public iPhone/web app-open counter. */
    public function appOpensStats(): JsonResponse
    {
        return response()
            ->json([
                'total' => AmanatAppOpen::totalCount(),
                'today' => AmanatAppOpen::todayCount(),
            ])
            ->header('Cache-Control', 'public, max-age=30');
    }

    /** Public counter for landing / Products card display. */
    public function stats(): JsonResponse
    {
        return response()
            ->json([
                'total' => AmanatDownload::totalCount(),
                'today' => AmanatDownload::todayCount(),
            ])
            ->header('Cache-Control', 'public, max-age=30');
    }
}
