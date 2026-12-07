<div wire:poll.30s class="relative me-3" x-data="{ open: false }" @click.outside="open = false">
    <button type="button" @click="open = !open" aria-label="Notifications"
            class="relative p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
        </svg>

        @if ($count > 0)
            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                {{ $count }}
            </span>
        @endif
    </button>

    <div x-show="open" style="display: none;"
         class="absolute right-0 mt-2 w-72 max-w-[90vw] sm:w-80 bg-white dark:bg-gray-800 rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50">
        <div class="flex items-center justify-between px-4 py-2 border-b border-gray-200 dark:border-gray-700">
            <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Notifications</span>
            @if ($count > 0)
                <button type="button" wire:click="markAllAsRead" class="text-xs text-indigo-600 hover:underline">
                    Tout marquer comme lu
                </button>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($notifications as $notification)
                <button type="button" wire:key="notif-{{ $notification->id }}"
                        wire:click="openNotification('{{ $notification->id }}')"
                        class="block w-full text-left px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <p class="text-sm text-gray-800 dark:text-gray-200">
                        <span class="font-medium">{{ $notification->data['replier_name'] }}</span>
                        a répondu au sujet « {{ $notification->data['thread_title'] }} »
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ $notification->created_at->diffForHumans() }}
                    </p>
                </button>
            @empty
                <p class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                    No new notifications.
                </p>
            @endforelse
        </div>
    </div>
</div>
