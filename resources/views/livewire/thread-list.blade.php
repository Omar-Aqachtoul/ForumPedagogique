<div class="py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Forum pédagogique</h1>
            <a href="{{ route('forum.threads.create') }}" wire:navigate
               class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                Nouveau sujet
            </a>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <input type="search" wire:model.live.debounce.400ms="search"
                   placeholder="Rechercher dans les sujets..."
                   class="flex-1 rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">

            <select wire:model.live="module"
                    class="rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
                <option value="">Tous les modules</option>
                @foreach ($modules as $m)
                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($threads as $thread)
                <a href="{{ route('forum.threads.show', $thread) }}" wire:navigate
                   wire:key="thread-{{ $thread->id }}"
                   class="block p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                        <span>{{ $thread->module->name }}</span>
                        @unless ($thread->isVisible())
                            <span class="px-2 py-0.5 rounded-full {{ $thread->isHidden() ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $thread->status->label() }}
                            </span>
                        @endunless
                    </div>
                    <p class="mt-1 font-medium text-gray-900 dark:text-gray-100">{{ $thread->title }}</p>
                    <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                        <span>Par {{ $thread->author->name }}</span>
                        <span>· {{ $thread->created_at->diffForHumans() }}</span>
                        @foreach ($thread->tags as $tag)
                            <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700">#{{ $tag->name }}</span>
                        @endforeach
                    </div>
                </a>
            @empty
                <p class="p-6 text-center text-gray-500 dark:text-gray-400">Aucun sujet trouvé.</p>
            @endforelse
        </div>

        {{ $threads->links() }}
    </div>
</div>
