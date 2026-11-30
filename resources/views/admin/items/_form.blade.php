@php $item = $item ?? null; @endphp

<div class="card">
  <div class="cols">
    <div>
      <div class="field">
        <label for="section">Section</label>
        <select id="section" name="section">
          <option value="collection" @selected(old('section', $item->section ?? 'collection') === 'collection')>Collection (arch cards)</option>
          <option value="kurti" @selected(old('section', $item->section ?? '') === 'kurti')>Short Kurtis (grid)</option>
        </select>
        @error('section') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="field">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $item->title ?? '') }}" required>
        <div class="hint">e.g. Sweetheart neckline</div>
        @error('title') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="field">
        <label for="subtitle">Small label above title</label>
        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $item->subtitle ?? '') }}">
        <div class="hint">Collection only, e.g. Silk blouse</div>
        @error('subtitle') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="field">
        <label for="sort_order">Order</label>
        <input type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" style="width:120px">
        <div class="hint">Smaller number shows first.</div>
        @error('sort_order') <div class="err">{{ $message }}</div> @enderror
      </div>

      <label class="check">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
        Show on website
      </label>
    </div>

    <div>
      <div class="field" style="margin-bottom:0">
        <label for="image">{{ $item ? 'Replace photo (leave empty to keep current)' : 'Photo (jpg, png, webp · max 4 MB)' }}</label>
        <div id="prev" class="prev {{ $item && $item->image ? 'has' : '' }}"
             @if ($item && $item->image) style="background-image:url('{{ asset($item->image) }}')" @endif>
          @unless ($item && $item->image) No photo selected @endunless
        </div>
        <input type="file" id="image" name="image" accept="image/*">
        @error('image') <div class="err">{{ $message }}</div> @enderror
      </div>
    </div>
  </div>

  <div class="actions" style="margin-top:22px">
    <button type="submit" class="abtn gold">Save</button>
    <a href="{{ route('admin.items.index') }}" class="abtn ghost">Cancel</a>
  </div>
</div>

<script>
  document.getElementById('image').addEventListener('change', function (e) {
    var f = e.target.files[0];
    if (!f) return;
    var p = document.getElementById('prev');
    p.style.backgroundImage = "url('" + URL.createObjectURL(f) + "')";
    p.textContent = '';
    p.classList.add('has');
  });
</script>