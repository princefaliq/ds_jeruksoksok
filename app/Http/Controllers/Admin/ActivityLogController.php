<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with(['causer' => function ($morphTo) {
            $morphTo->morphWith([User::class]);
        }])
            ->when($request->search, fn ($q, $s) =>
            $q->where('description', 'like', "%{$s}%"))
            ->when($request->user_id, fn ($q, $u) =>
            $q->where('causer_id', $u)->where('causer_type', User::class))
            ->when($request->log_name, fn ($q, $l) =>
            $q->where('log_name', $l))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // ── Inject ip & device ke setiap item ──
        $query->getCollection()->transform(function (Activity $activity) {
            $props = $activity->properties ?? collect();
            $props = $props instanceof \Illuminate\Support\Collection
                ? $props->toArray()
                : (array) $props;

            $ua = $props['user_agent'] ?? null;

            $activity->setAttribute('ip', $props['ip'] ?? '-');
            $activity->setAttribute('device', $ua ? $this->parseUserAgent($ua) : null);

            return $activity;
        });

        $users = User::select('id', 'name')->orderBy('name')->get();

        $logNames = Activity::select('log_name')
            ->distinct()
            ->pluck('log_name')
            ->filter()
            ->values();

        return Inertia::render('activity-logs/Index', [
            'logs'     => $query,
            'users'    => $users,
            'logNames' => $logNames,
            'filters'  => [
                'search'   => $request->search ?? null,
                'user_id'  => $request->user_id ?? null,
                'log_name' => $request->log_name ?? null,
            ],
        ]);
    }

    /**
     * Parse User-Agent secara manual (tanpa library).
     */
    private function parseUserAgent(string $ua): array
    {
        $uaLower = strtolower($ua);

        // ── Browser ──
        $browser = 'Unknown';
        if (str_contains($uaLower, 'edg/')) {
            $browser = 'Edge';
        } elseif (str_contains($uaLower, 'opr/') || str_contains($uaLower, 'opera')) {
            $browser = 'Opera';
        } elseif (str_contains($uaLower, 'chrome') && !str_contains($uaLower, 'chromium')) {
            $browser = 'Chrome';
        } elseif (str_contains($uaLower, 'firefox')) {
            $browser = 'Firefox';
        } elseif (str_contains($uaLower, 'safari') && !str_contains($uaLower, 'chrome')) {
            $browser = 'Safari';
        } elseif (str_contains($uaLower, 'msie') || str_contains($uaLower, 'trident')) {
            $browser = 'Internet Explorer';
        }

        // ── Platform / OS ──
        $platform = 'Unknown';
        if (str_contains($uaLower, 'windows nt 10')) {
            $platform = 'Windows 10/11';
        } elseif (str_contains($uaLower, 'windows nt 6.3')) {
            $platform = 'Windows 8.1';
        } elseif (str_contains($uaLower, 'windows nt 6.1')) {
            $platform = 'Windows 7';
        } elseif (str_contains($uaLower, 'windows')) {
            $platform = 'Windows';
        } elseif (str_contains($uaLower, 'android')) {
            $platform = 'Android';
        } elseif (str_contains($uaLower, 'iphone') || str_contains($uaLower, 'ipad')) {
            $platform = 'iOS';
        } elseif (str_contains($uaLower, 'mac os x')) {
            $platform = 'macOS';
        } elseif (str_contains($uaLower, 'linux')) {
            $platform = 'Linux';
        }

        // ── Device type ──
        $isMobile = (bool) preg_match('/(android|iphone|ipad|ipod|mobile|blackberry|opera mini|iemobile)/i', $ua);
        $isTablet = (bool) preg_match('/(ipad|tablet|playbook|silk)/i', $ua);
        $isRobot  = (bool) preg_match('/(bot|crawler|spider|crawling|slurp|bingpreview|facebookexternalhit)/i', $ua);

        $device = $isRobot ? 'Bot'
            : ($isTablet ? 'Tablet'
                : ($isMobile ? 'Mobile'
                    : 'Desktop'));

        return [
            'browser'   => $browser,
            'platform'  => $platform,
            'device'    => $device,
            'is_mobile' => $isMobile,
            'is_robot'  => $isRobot,
        ];
    }
}
