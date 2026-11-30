<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kanika Admin</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 grid gap-6 sm:grid-cols-3">
            @if (auth()->user()->is_admin)
                <a href="{{ route('admin.items.index') }}" class="bg-white shadow-sm sm:rounded-lg p-6 hover:shadow-md">
                    <div class="font-semibold">Photos</div>
                    <p class="text-sm text-gray-500 mt-1">Add or change Collection and Kurti photos.</p>
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="bg-white shadow-sm sm:rounded-lg p-6 hover:shadow-md">
                    <div class="font-semibold">Site Settings</div>
                    <p class="text-sm text-gray-500 mt-1">Phone, address, hours, Instagram, YouTube.</p>
                </a>
            @else
                <div class="bg-white shadow-sm sm:rounded-lg p-6 sm:col-span-3">You're logged in, but this account is not an admin.</div>
            @endif
            <a href="{{ url('/') }}" target="_blank" class="bg-white shadow-sm sm:rounded-lg p-6 hover:shadow-md">
                <div class="font-semibold">View website</div>
                <p class="text-sm text-gray-500 mt-1">Open the public site.</p>
            </a>
        </div>
    </div>
</x-app-layout>