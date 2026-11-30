<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Site Settings</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-5">
                @csrf
                @method('PUT')

                @foreach ($fields as $key => $label)
                    <div>
                        <x-input-label :for="$key" :value="$label" />
                        <x-text-input :id="$key" :name="$key" type="text" class="mt-1 block w-full" :value="old($key, $values[$key])" />
                        <x-input-error :messages="$errors->get($key)" class="mt-2" />
                    </div>
                @endforeach

                <x-primary-button>Save settings</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>