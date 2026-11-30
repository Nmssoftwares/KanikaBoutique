<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Collection &amp; Kurti Photos</h2>
            <a href="{{ route('admin.items.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md text-xs uppercase tracking-widest hover:bg-gray-700">Add new</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if (session('status'))
                <div class="p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
            @endif

            @foreach (['collection' => 'Collection (arch cards)', 'kurti' => 'Short Kurtis (grid)'] as $sec => $label)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-lg mb-4">{{ $label }}</h3>

                    @forelse (($items[$sec] ?? []) as $item)
                        <div class="flex items-center gap-4 py-3 border-t">
                            <img src="{{ asset($item->image) }}" alt="" class="w-14 h-16 object-cover rounded">
                            <div class="flex-1">
                                <div class="font-medium">{{ $item->title }}</div>
                                <div class="text-sm text-gray-500">
                                    {{ $item->subtitle }} &middot; order {{ $item->sort_order }}
                                    @unless ($item->is_active) &middot; <span class="text-red-600">hidden</span> @endunless
                                </div>
                            </div>
                            <a href="{{ route('admin.items.edit', $item) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Delete this item?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-gray-500">Nothing here yet.</p>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>