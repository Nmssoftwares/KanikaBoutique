<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $days  = in_array((int) $request->query('days'), [7, 30, 90], true) ? (int) $request->query('days') : 30;
        $from  = now()->subDays($days - 1)->toDateString();
        $today = now()->toDateString();

        // views + visitors per day
        $rows = Visit::where('type', 'view')
            ->where('visited_on', '>=', $from)
            ->selectRaw('visited_on, count(*) as views, count(distinct visitor) as uniques')
            ->groupBy('visited_on')
            ->get()
            ->keyBy(fn ($r) => substr((string) $r->visited_on, 0, 10));

        // one entry for every day, even days with 0 views
        $series = collect(range($days - 1, 0))->map(function ($ago) use ($rows) {
            $d = now()->subDays($ago);
            $r = $rows->get($d->toDateString());

            return ['date' => $d, 'views' => (int) ($r->views ?? 0), 'uniques' => (int) ($r->uniques ?? 0)];
        });

        $todayRow = $rows->get($today);
        $stats = [
            'today_views'    => (int) ($todayRow->views ?? 0),
            'today_visitors' => (int) ($todayRow->uniques ?? 0),
            'range_views'    => $series->sum('views'),
            'range_visitors' => $series->sum('uniques'),   // unique per day, added up
            'all_views'      => Visit::where('type', 'view')->count(),
        ];

        $base = Visit::where('type', 'view')->where('visited_on', '>=', $from);

        $devices = (clone $base)->selectRaw('device, count(*) as n')
            ->groupBy('device')->orderByDesc('n')->pluck('n', 'device');

        $sources = (clone $base)->selectRaw('source, count(*) as n')
            ->groupBy('source')->orderByDesc('n')->limit(8)->pluck('n', 'source');

        $clicks = Visit::where('type', 'click')->where('visited_on', '>=', $from)
            ->selectRaw('label, count(*) as n')
            ->groupBy('label')->orderByDesc('n')->pluck('n', 'label');

        return view('admin.analytics', [
            'days'    => $days,
            'stats'   => $stats,
            'series'  => $series,
            'max'     => max(1, $series->max('views')),
            'devices' => $devices,
            'sources' => $sources,
            'clicks'  => $clicks,
        ]);
    }
}