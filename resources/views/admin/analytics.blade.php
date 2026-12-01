<x-admin-layout title="Analytics">
  <div class="range">
    @foreach ([7, 30, 90] as $d)
      <a href="{{ route('admin.analytics', ['days' => $d]) }}" class="{{ $days === $d ? 'on' : '' }}">Last {{ $d }} days</a>
    @endforeach
  </div>

  <div class="stats">
    <div class="stat"><b>{{ number_format($stats['today_views']) }}</b><span>Views today</span></div>
    <div class="stat"><b>{{ number_format($stats['today_visitors']) }}</b><span>Visitors today</span></div>
    <div class="stat"><b>{{ number_format($stats['range_views']) }}</b><span>Views · {{ $days }} days</span></div>
    <div class="stat"><b>{{ number_format($stats['range_visitors']) }}</b><span>Visitors · {{ $days }} days</span></div>
  </div>

  <div class="card">
    <h2>Views per day</h2>
    <p class="sub">All-time views: {{ number_format($stats['all_views']) }}. Your own visits while logged in are not counted.</p>

    <div class="chart">
      @foreach ($series as $p)
        <div class="col" title="{{ $p['date']->format('d M') }}: {{ $p['views'] }} views, {{ $p['uniques'] }} visitors">
          <div class="bar {{ $p['views'] ? '' : 'zero' }}" style="height: {{ max(1, round($p['views'] / $max * 100)) }}%"></div>
        </div>
      @endforeach
    </div>
    <div class="axis">
      <span>{{ $series->first()['date']->format('d M') }}</span>
      <span>{{ $series->last()['date']->format('d M') }}</span>
    </div>
  </div>

  <div class="grid3">
    {{-- Devices --}}
    <div class="card">
      <h2>Devices</h2>
      <p class="sub">What visitors use</p>
      @php $dTotal = max(1, $devices->sum()); @endphp
      @forelse ($devices as $name => $n)
        <div class="hbar">
          <div class="row"><span>{{ ucfirst($name) }}</span><span>{{ $n }} · {{ round($n / $dTotal * 100) }}%</span></div>
          <div class="track"><div class="fill" style="width: {{ round($n / $dTotal * 100) }}%"></div></div>
        </div>
      @empty
        <p class="sub">No data yet.</p>
      @endforelse
    </div>

    {{-- Sources --}}
    <div class="card">
      <h2>Where from</h2>
      <p class="sub">Top sources</p>
      @php $sTotal = max(1, $stats['range_views']); @endphp
      @forelse ($sources as $name => $n)
        <div class="hbar">
          <div class="row"><span>{{ $name ?: 'Direct' }}</span><span>{{ $n }} · {{ round($n / $sTotal * 100) }}%</span></div>
          <div class="track"><div class="fill" style="width: {{ round($n / $sTotal * 100) }}%"></div></div>
        </div>
      @empty
        <p class="sub">No data yet.</p>
      @endforelse
    </div>

    {{-- Button clicks --}}
    <div class="card">
      <h2>Button clicks</h2>
      <p class="sub">What visitors tapped</p>
      @php
        $names = ['call' => 'Call', 'whatsapp' => 'WhatsApp', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'directions' => 'Directions'];
        $cMax = max(1, $clicks->max() ?? 1);
      @endphp
      @forelse ($clicks as $label => $n)
        <div class="hbar">
          <div class="row"><span>{{ $names[$label] ?? ucfirst($label) }}</span><span>{{ $n }}</span></div>
          <div class="track"><div class="fill" style="width: {{ round($n / $cMax * 100) }}%"></div></div>
        </div>
      @empty
        <p class="sub">No clicks yet.</p>
      @endforelse
    </div>
  </div>
</x-admin-layout>