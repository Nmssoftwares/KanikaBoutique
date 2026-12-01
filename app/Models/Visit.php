<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Visit extends Model
{
    protected $guarded = [];

    public static function record(Request $request, string $type = 'view', ?string $label = null): void
    {
        // never count the admin browsing the site
        if (auth()->check()) {
            return;
        }

        // skip bots and link-preview fetchers
        $ua = (string) $request->userAgent();
        if ($ua === '' || preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|curl|wget|python|httpclient|headless|lighthouse|monitor/i', $ua)) {
            return;
        }

        $today = now()->toDateString();

        try {
            static::create([
                'type'       => $type,
                'label'      => $label,
                'visited_on' => $today,
                // anonymous: one-way hash that changes every day, no raw IP stored
                'visitor'    => hash_hmac('sha256', $request->ip() . '|' . $ua . '|' . $today, config('app.key')),
                'device'     => self::device($ua),
                'source'     => $type === 'view' ? self::source($request, $ua) : null,
            ]);
        } catch (\Throwable $e) {
            report($e); // analytics must never break the website
        }
    }

    private static function device(string $ua): string
    {
        if (preg_match('/ipad|tablet/i', $ua) || (stripos($ua, 'android') !== false && stripos($ua, 'mobile') === false)) {
            return 'tablet';
        }

        return preg_match('/mobile|android|iphone|ipod/i', $ua) ? 'mobile' : 'desktop';
    }

    private static function source(Request $request, string $ua): string
    {
        $host = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);
        $host = $host ? preg_replace('/^www\./', '', strtolower($host)) : null;

        // coming from our own site doesn't count as a source
        if ($host && $host === preg_replace('/^www\./', '', $request->getHost())) {
            $host = null;
        }

        if (! $host) {
            if (stripos($ua, 'Instagram') !== false) return 'instagram.com';
            if (stripos($ua, 'FBAN') !== false || stripos($ua, 'FBAV') !== false) return 'facebook.com';

            return 'Direct';
        }

        if ($host === 'l.instagram.com') return 'instagram.com';
        if (in_array($host, ['l.facebook.com', 'm.facebook.com', 'lm.facebook.com'], true)) return 'facebook.com';

        return substr($host, 0, 100);
    }
}