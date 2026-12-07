<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold tracking-tight text-white">
            {{ __('Profile') }}
        </h2>
        <p class="mt-1 text-sm text-slate-400">
            Manage your personal information, password and account.
        </p>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 transition hover:border-indigo-500/40 sm:p-8">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 transition hover:border-indigo-500/40 sm:p-8">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="rounded-2xl border border-rose-500/20 bg-slate-900 p-6 transition hover:border-rose-500/40 sm:p-8">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
