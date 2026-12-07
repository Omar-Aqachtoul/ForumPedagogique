<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 space-y-4">
                <p class="text-gray-900 dark:text-gray-100">
                    Hello <span class="font-semibold">{{ auth()->user()->name }}</span>,
                    your role is
                    <span class="font-semibold">
                        {{ str(auth()->user()->role->name)->headline() }}
                    </span>.
                </p>

                <a href="{{ route('forum.index') }}"
                   wire:navigate
                   class="inline-block px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                    Open the forum
                </a>
            </div>
        </div>
    </div>
</x-app-layout>