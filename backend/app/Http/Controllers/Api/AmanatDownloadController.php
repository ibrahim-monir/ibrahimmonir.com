<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AmanatAppOpen;
use App\Models\AmanatDownload;
use App\Models\AmanatRelease;
use App\Models\AmanatVisit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AmanatDownloadController extends Controller
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|facebookexternalhit|facebot|preview|headless|pingdom|uptimerobot|whatsapp|telegram|discord|twitter|linkedin|embedly|quora|pinterest|semrush|ahrefs|mj12|dotbot|petalbot|bytespider|gptbot|claudebot|ccbot/i';

    /** Public /amanat/version.json — latest release from DB, never cached long. */
    public function version(): JsonResponse
    {
        $release = AmanatRelease::latestRelease();

        $data = $release ? $release->toVersionArray() : [
            'versionName' => '3.4',
            'versionCode' => 9,
            'changelog_bn' => '',
            'changelog_en' => '',
            'download_url' => 'https://ibrahimmonir.com/amanat',
        ];

        return response()->json($data)
            ->header('Cache-Control', 'no-cache, max-age=60');
    }

    /** Count (humans only), then serve latest uploaded APK or redirect to static APK. */
    public function download(Request $request): RedirectResponse|BinaryFileResponse
    {
        $ua = (string) $request->userAgent();

        if ($ua !== '' && ! preg_match(self::BOT_PATTERN, $ua)) {
            AmanatDownload::incrementToday();
        }

        $release = AmanatRelease::latestRelease();

        if ($release && $release->apk_path && Storage::disk('public')->exists($release->apk_path)) {
            return response()->download(
                Storage::disk('public')->path($release->apk_path),
                'amanat.apk',
                ['Content-Type' => 'application/vnd.android.package-archive']
            );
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

    /**
     * Count one /amanat landing visit (humans only). Privacy-friendly:
     * only a salted daily hash is kept for the unique count — no IP/UA
     * stored, and totals are admin-only (never returned here).
     */
    public function visit(Request $request): JsonResponse
    {
        $ua = (string) $request->userAgent();

        if ($ua !== '' && ! preg_match(self::BOT_PATTERN, $ua)) {
            $hash = hash('sha256', implode('|', [
                AmanatVisit::todayDhaka(),
                (string) $request->ip(),
                $ua,
                (string) config('app.key'),
            ]));

            AmanatVisit::recordVisit($hash);
        }

        return response()->json(['ok' => true]);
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
