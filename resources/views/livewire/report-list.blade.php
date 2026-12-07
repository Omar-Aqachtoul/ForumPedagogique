<div class="py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Signalements à traiter</h1>

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($reports as $report)
                <div wire:key="report-{{ $report->id }}" class="p-4 space-y-2">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                        <span>{{ $report->thread->module->name }}</span>
                        <span class="px-2 py-0.5 rounded-full
                            {{ $report->thread->isHidden() ? 'bg-red-100 text-red-800' : ($report->thread->isLocked() ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                            {{ $report->thread->status->label() }}
                        </span>
                    </div>

                    <a href="{{ route('forum.threads.show', $report->thread) }}" wire:navigate
                       class="block font-medium text-indigo-600 hover:underline">
                        {{ $report->thread->title }}
                    </a>

                    <p class="whitespace-pre-line text-sm text-gray-800 dark:text-gray-200">{{ $report->reason }}</p>

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Signalé par {{ $report->reporter->name }} · {{ $report->created_at->diffForHumans() }}
                        </span>
                        <button type="button" wire:click="resolve({{ $report->id }})"
                                class="px-3 py-1.5 text-sm rounded-md bg-indigo-600 text-white hover:bg-indigo-500">
                            Marquer comme traité
                        </button>
                    </div>
                </div>
            @empty
                <p class="p-6 text-center text-gray-500 dark:text-gray-400">Aucun signalement en attente.</p>
            @endforelse
        </div>

        {{ $reports->links() }}
    </div>
</div>
