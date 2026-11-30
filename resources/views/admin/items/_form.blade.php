@php $item = $item ?? null; @endphp

<div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-5">
    <div>
        <x-input-label for="section" value="Section" />
        <select id="section" name="section" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <option value="collection" @selected(old('section', $item->section ?? 'collection') === 'collection')>Collection (arch cards)</option>
            <option value="kurti" @selected(old('section', $item->section ?? '') === 'kurti')>Short Kurtis (grid)</option>
        </select>
        <x-input-error :messages="$errors->get('section')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="title" value="Title (e.g. Sweetheart neckline)" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $item->title ?? '')" required />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="subtitle" value="Small label above title (Collection only, e.g. Silk blouse)" />
        <x-text-input id="subtitle" name="subtitle" type="text" class="mt-1 block w-full" :value="old('subtitle', $item->subtitle ?? '')" />
        <x-input-error :messages="$errors->get('subtitle')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="sort_order" value="Order (smaller number shows first)" />
        <x-text-input id="sort_order" name="sort_order" type="number" min="0" class="mt-1 block w-32" :value="old('sort_order', $item->sort_order ?? 0)" />
        <x-input-error :messages="$errors->get('sort_order')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="image" :value="$item ? 'Replace photo (leave empty to keep current)' : 'Photo (jpg, png, webp, max 4 MB)'" />
        @if ($item && $item->image)
            <img src="{{ asset($item->image) }}" alt="" class="w-28 rounded my-2">
        @endif
        <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full">
        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>

    <label class="inline-flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked(old('is_active', $item->is_active ?? true))>
        <span>Show on website</span>
    </label>

    <div class="flex items-center gap-4">
        <x-primary-button>Save</x-primary-button>
        <a href="{{ route('admin.items.index') }}" class="text-gray-600 hover:underline">Cancel</a>
    </div>
</div>