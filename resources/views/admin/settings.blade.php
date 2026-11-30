<x-admin-layout title="Site Settings">
  @php
    $groups = [
      'Website banner'  => ['top_bar'],
      'Contact & shop'  => ['phone', 'whatsapp', 'address', 'hours'],
      'Social media'    => ['instagram', 'youtube'],
    ];
  @endphp

  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')

    @foreach ($groups as $heading => $keys)
      <div class="card">
        <h2>{{ $heading }}</h2>
        <p class="sub">&nbsp;</p>
        @foreach ($keys as $key)
          <div class="field">
            <label for="{{ $key }}">{{ $fields[$key] }}</label>
            <input type="text" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}">
            @error($key) <div class="err">{{ $message }}</div> @enderror
          </div>
        @endforeach
      </div>
    @endforeach

    <button type="submit" class="abtn gold">Save settings</button>
  </form>
</x-admin-layout> 