<div class="py-8">
    <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 sm:p-8">
            <div class="pointer-events-none absolute -top-24 left-1/2 h-48 w-72 -translate-x-1/2 rounded-full bg-indigo-600/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6 text-indigo-400" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 0 1-1.125-1.125v-3.75ZM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-8.25ZM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-2.25Z" />
                    </svg>
                </span>

                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Module management</h1>
                    <p class="mt-1 text-sm text-slate-400">Create, rename and remove the forum modules.</p>
                </div>
            </div>
        </div>

        {{-- New module --}}
        <form wire:submit="addModule" class="space-y-5 rounded-2xl border border-slate-800 bg-slate-900 p-6 sm:p-8">
            <h2 class="text-lg font-semibold text-white">New module</h2>

            <div>
                <label for="new-module-name" class="block text-sm font-medium text-slate-200">Name</label>
                <input type="text" wire:model="name" id="new-module-name" placeholder="e.g. Mathematics"
                       class="mt-2 block w-full rounded-xl border-slate-700 bg-slate-950 text-slate-100 placeholder-slate-500 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('name') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="new-module-description" class="block text-sm font-medium text-slate-200">
                    Description <span class="font-normal text-slate-500">(optional)</span>
                </label>
                <input type="text" wire:model="description" id="new-module-description" placeholder="Short description"
                       class="mt-2 block w-full rounded-xl border-slate-700 bg-slate-950 text-slate-100 placeholder-slate-500 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('description') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add module
            </button>
        </form>

        @error('remove')
            <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-300">{{ $message }}</div>
        @enderror

        {{-- Modules list --}}
        <div class="divide-y divide-slate-800 overflow-hidden rounded-2xl border border-slate-800 bg-slate-900">
            @forelse ($modules as $module)
                <div wire:key="module-{{ $module->id }}" class="p-5">
                    @if ($editingId === $module->id)
                        <form wire:submit="saveEdit" class="space-y-3">
                            <div>
                                <label for="edit-module-name-{{ $module->id }}" class="block text-sm font-medium text-slate-200">Name</label>
                                <input type="text" wire:model="editName" id="edit-module-name-{{ $module->id }}"
                                       class="mt-2 block w-full rounded-xl border-slate-700 bg-slate-950 text-slate-100 placeholder-slate-500 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('editName') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="edit-module-description-{{ $module->id }}" class="block text-sm font-medium text-slate-200">
                                    Description <span class="font-normal text-slate-500">(optional)</span>
                                </label>
                                <input type="text" wire:model="editDescription" id="edit-module-description-{{ $module->id }}"
                                       class="mt-2 block w-full rounded-xl border-slate-700 bg-slate-950 text-slate-100 placeholder-slate-500 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('editDescription') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <button type="submit"
                                        class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                                    Save
                                </button>
                                <button type="button" wire:click="cancelEdit"
                                        class="inline-flex items-center justify-center rounded-xl border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-100 shadow-sm transition hover:border-indigo-500/60 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="font-semibold text-white">{{ $module->name }}</p>
                                <p class="mt-0.5 text-sm text-slate-400">
                                    {{ $module->description }}{{ $module->description ? ' · ' : '' }}{{ $module->threads_count }} {{ \Illuminate\Support\Str::plural('thread', $module->threads_count) }}
                                </p>
                            </div>

                            <div class="flex shrink-0 gap-2">
                                <button type="button" wire:click="startEdit({{ $module->id }})"
                                        class="inline-flex items-center justify-center rounded-xl border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-100 shadow-sm transition hover:border-indigo-500/60 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                                    Edit
                                </button>
                                <button type="button" wire:click="removeModule({{ $module->id }})"
                                        wire:confirm="Delete this module?"
                                        class="inline-flex items-center justify-center rounded-xl border border-rose-500/40 bg-slate-900 px-4 py-2 text-sm font-semibold text-rose-300 shadow-sm transition hover:bg-rose-500/10 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                                    Delete
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="flex flex-col items-center px-6 py-14 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6 text-indigo-400" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </span>
                    <p class="mt-4 text-sm font-medium text-slate-300">No modules yet.</p>
                    <p class="mt-1 text-sm text-slate-500">Use the form above to create the first one.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
