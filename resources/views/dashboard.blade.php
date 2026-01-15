<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-emerald-900 leading-tight">
            {{ __('User Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl border border-emerald-100">
                <div class="p-8 text-emerald-900">
                    <h3 class="text-lg font-semibold mb-2">Hello, {{ Auth::user()->name }}!</h3>
                    <p class="text-emerald-800/80">{{ __("You're successfully logged into your unique (and cute) system.") }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>