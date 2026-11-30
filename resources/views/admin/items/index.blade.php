<x-admin-layout title="Photos">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:20px;flex-wrap:wrap">
    <p class="sub" style="margin:0">These photos appear on your website. Hide a photo to remove it from the site without deleting it.</p>
    <a href="{{ route('admin.items.create') }}" class="abtn gold">+ Add photo</a>
  </div>

  @foreach (['collection' => 'Collection (arch cards)', 'kurti' => 'Short Kurtis'] as $sec => $label)
    <div class="card">
      <h2>{{ $label }}</h2>
      <p class="sub">{{ count($items[$sec] ?? []) }} photos</p>

      <div class="cards">
        @forelse (($items[$sec] ?? []) as $item)
          <div class="icard {{ $item->is_active ? '' : 'off' }}">
            <div class="im" style="background-image:url('{{ asset($item->image) }}')"></div>
            <div class="bd">
              <div class="t">{{ $item->title }}@unless ($item->is_active)<span class="badge">Hidden</span>@endunless</div>
              <div class="m">{{ $item->subtitle ?: '—' }} · order {{ $item->sort_order }}</div>
            </div>
            <div class="ac">
              <a href="{{ route('admin.items.edit', $item) }}" class="abtn ghost sm">Edit</a>
              <form method="POST" action="{{ route('admin.items.toggle', $item) }}">
                @csrf @method('PATCH')
                <button class="abtn ghost sm">{{ $item->is_active ? 'Hide' : 'Show' }}</button>
              </form>
              <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Delete this photo permanently?')">
                @csrf @method('DELETE')
                <button class="abtn danger sm">Delete</button>
              </form>
            </div>
          </div>
        @empty
          <p class="sub">No photos yet.</p>
        @endforelse
      </div>
    </div>
  @endforeach
</x-admin-layout>