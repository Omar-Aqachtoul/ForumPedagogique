<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <a href="{{ route('forum.index') }}" wire:navigate class="text-sm text-indigo-600 hover:underline">
            ← Retour aux sujets
        </a>

        @if ($notice)
            <div class="p-3 rounded-md bg-green-50 text-green-800 text-sm">{{ $notice }}</div>
        @endif

        {{-- Le sujet --}}
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-4">
            @php
                $badge = match ($thread->status) {
                    \App\Enums\ThreadStatus::Visible => 'bg-green-100 text-green-800',
                    \App\Enums\ThreadStatus::Hidden => 'bg-red-100 text-red-800',
                    \App\Enums\ThreadStatus::Locked => 'bg-yellow-100 text-yellow-800',
                };
            @endphp

            <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <span>{{ $thread->module->name }}</span>
                <span class="px-2 py-0.5 rounded-full text-xs {{ $badge }}">{{ $thread->status->label() }}</span>
            </div>

            <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $thread->title }}</h1>
            <p class="whitespace-pre-line text-gray-800 dark:text-gray-200">{{ $thread->body }}</p>

            <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <span>Par {{ $thread->author->name }} · {{ $thread->created_at->diffForHumans() }}</span>
                @foreach ($thread->tags as $tag)
                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-xs">#{{ $tag->name }}</span>
                @endforeach
            </div>

            <div class="flex flex-wrap items-start gap-3 pt-2">
                @can('follow', $thread)
                    <button type="button" wire:click="toggleFollow"
                            class="px-3 py-1.5 text-sm rounded-md border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                        {{ $isFollowing ? 'Ne plus suivre' : 'Suivre ce sujet' }}
                    </button>
                @endcan

                @can('report', $thread)
                    @if ($hasReported)
                        <span class="px-3 py-1.5 text-sm text-gray-500 dark:text-gray-400">Vous avez déjà signalé ce sujet.</span>
                    @else
                        <div x-data="{ open: false }">
                            <button type="button" @click="open = !open"
                                    class="px-3 py-1.5 text-sm rounded-md border border-red-300 text-red-700 hover:bg-red-50">
                                Signaler
                            </button>
                            <form x-show="open" style="display: none;" wire:submit="report" class="mt-3 space-y-2">
                                <textarea wire:model="reason" rows="3" placeholder="Pourquoi signalez-vous ce sujet ?"
                                          class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700"></textarea>
                                @error('reason') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                                <button type="submit" class="px-3 py-1.5 text-sm rounded-md bg-red-600 text-white hover:bg-red-500">
                                    Envoyer le signalement
                                </button>
                            </form>
                        </div>
                    @endif
                @endcan
            </div>
        </div>

        {{-- Modération --}}
        @can('moderate', $thread)
            @php
                $labels = [
                    'masque' => 'Masquer',
                    'verrouille' => 'Verrouiller',
                    'visible' => $thread->isLocked() ? 'Déverrouiller' : 'Rendre visible',
                ];
            @endphp
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4 border-l-4 border-indigo-500">
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Modération</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ($thread->status->allowedTransitions() as $to)
                        <button type="button" wire:click="changeStatus('{{ $to->value }}')"
                                class="px-3 py-1.5 text-sm rounded-md bg-indigo-600 text-white hover:bg-indigo-500">
                            {{ $labels[$to->value] }}
                        </button>
                    @endforeach
                </div>
                @error('status') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        @endcan

        {{-- Les réponses --}}
        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
            {{ $replies->count() }} réponse(s)
        </h2>

        @foreach ($replies as $reply)
            <div wire:key="reply-{{ $reply->id }}"
                 class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4 flex gap-4 {{ $reply->is_best ? 'ring-2 ring-green-500' : '' }}">

                {{-- Votes --}}
                <div class="flex flex-col items-center text-gray-400">
                    @can('vote', $reply)
                        <button type="button" wire:click="vote({{ $reply->id }}, 1)" title="Utile"
                                class="{{ (int) ($myVotes[$reply->id] ?? 0) === 1 ? 'text-green-600' : '' }} hover:text-green-600">▲</button>
                    @endcan

                    <span class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ (int) ($reply->score ?? 0) }}</span>

                    @can('vote', $reply)
                        <button type="button" wire:click="vote({{ $reply->id }}, -1)" title="Pas utile"
                                class="{{ (int) ($myVotes[$reply->id] ?? 0) === -1 ? 'text-red-600' : '' }} hover:text-red-600">▼</button>
                    @endcan
                </div>

                <div class="flex-1 space-y-2">
                    @if ($reply->is_best)
                        <span class="inline-block px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-800">
                            ✔ Meilleure réponse
                        </span>
                    @endif

                    <p class="whitespace-pre-line text-gray-800 dark:text-gray-200">{{ $reply->body }}</p>

                    <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                        <span>Par {{ $reply->author->name }} · {{ $reply->created_at->diffForHumans() }}</span>

                        @can('markBestReply', $thread)
                            <button type="button" wire:click="markBest({{ $reply->id }})" class="text-green-700 hover:underline">
                                {{ $reply->is_best ? 'Retirer « meilleure réponse »' : 'Marquer comme meilleure réponse' }}
                            </button>
                        @endcan
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Répondre --}}
        @can('reply', $thread)
            <form wire:submit="addReply" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Votre réponse</label>
                <textarea wire:model="body" rows="4"
                          class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700"></textarea>
                @error('body') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                    Répondre
                </button>
            </form>
        @else
            @if ($thread->isLocked())
                <p class="text-sm text-gray-500 dark:text-gray-400">Ce sujet est verrouillé : on ne peut plus répondre.</p>
            @endif
        @endcan
    </div>
</div>
