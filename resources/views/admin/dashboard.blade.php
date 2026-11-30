<x-admin-layout title="Dashboard">
  @if (! auth()->user()->is_admin)
    <div class="warn">You're logged in, but this account is not an admin, so there is nothing to manage here.</div>
  @else
    @php
      $addr  = \App\Models\Content::get('address');
      $phone = \App\Models\Content::get('phone');
      $hours = \App\Models\Content::get('hours');
      $ig    = \App\Models\Content::get('instagram');
      $yt    = \App\Models\Content::get('youtube');
    @endphp

    @if (! $addr || str_contains($addr, 'YOUR SHOP'))
      <div class="warn">Your shop address is not set yet. <a href="{{ route('admin.settings.edit') }}">Add it in Site Settings →</a></div>
    @endif
    @if (! $ig || str_contains($ig, 'INSTA_ID') || ! $yt || str_contains($yt, 'YOUTUBE_ID'))
      <div class="warn">Instagram or YouTube is still a placeholder. <a href="{{ route('admin.settings.edit') }}">Fix in Site Settings →</a></div>
    @endif

    <div class="stats">
      <div class="stat"><b>{{ $collection }}</b><span>Collection photos</span></div>
      <div class="stat"><b>{{ $kurti }}</b><span>Kurti photos</span></div>
      <div class="stat"><b>{{ $collection + $kurti }}</b><span>Total photos</span></div>
      <div class="stat"><b>{{ $hidden }}</b><span>Hidden</span></div>
    </div>

    <div class="grid2">
      <div class="card">
        <h2>Latest photos</h2>
        <p class="sub">Most recently added to your website.</p>
        <div class="thumbs">
          @forelse ($recent as $item)
            <div style="background-image:url('{{ asset($item->image) }}')" title="{{ $item->title }}"></div>
          @empty
            <p class="sub">No photos yet.</p>
          @endforelse
        </div>
        <div class="actions" style="margin-top:18px">
          <a href="{{ route('admin.items.create') }}" class="abtn gold">+ Add photo</a>
          <a href="{{ route('admin.items.index') }}" class="abtn ghost">Manage all</a>
        </div>
      </div>

      <div class="card">
        <h2>Shop details</h2>
        <p class="sub">What visitors see in the contact section.</p>
        <dl class="kv">
          <dt>Phone</dt><dd>{{ $phone ?: '—' }}</dd>
          <dt>Address</dt><dd>{{ $addr ?: '—' }}</dd>
          <dt>Hours</dt><dd>{{ $hours ?: '—' }}</dd>
          <dt>Instagram</dt><dd>{{ $ig ?: '—' }}</dd>
          <dt>YouTube</dt><dd>{{ $yt ?: '—' }}</dd>
        </dl>
        <div class="actions" style="margin-top:18px">
          <a href="{{ route('admin.settings.edit') }}" class="abtn ghost">Edit details</a>
        </div>
      </div>
    </div>
  @endif
</x-admin-layout>