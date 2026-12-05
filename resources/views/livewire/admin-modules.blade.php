<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Gestion des modules</h1>

        <form wire:submit="addModule" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-3">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Nouveau module</h2>

            <div>
                <input type="text" wire:model="name" placeholder="Nom du module"
                       class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <input type="text" wire:model="description" placeholder="Description (facultatif)"
                       class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                Ajouter
            </button>
        </form>

        @error('remove')
            <div class="p-3 rounded-md bg-red-50 text-red-800 text-sm">{{ $message }}</div>
        @enderror

        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($modules as $module)
                <div wire:key="module-{{ $module->id }}" class="p-4">
                    @if ($editingId === $module->id)
                        <form wire:submit="saveEdit" class="space-y-2">
                            <input type="text" wire:model="editName"
                                   class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
                            @error('editName') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                            <input type="text" wire:model="editDescription" placeholder="Description (facultatif)"
                                   class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
                            @error('editDescription') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                            <div class="flex gap-2">
                                <button type="submit" class="px-3 py-1.5 text-sm rounded-md bg-indigo-600 text-white hover:bg-indigo-500">
                                    Enregistrer
                                </button>
                                <button type="button" wire:click="cancelEdit"
                                        class="px-3 py-1.5 text-sm rounded-md border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200">
                                    Annuler
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $module->name }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $module->description }} {{ $module->description ? '·' : '' }} {{ $module->threads_count }} sujet(s)
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" wire:click="startEdit({{ $module->id }})"
                                        class="px-3 py-1.5 text-sm rounded-md border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Modifier
                                </button>
                                <button type="button" wire:click="removeModule({{ $module->id }})"
                                        wire:confirm="Supprimer ce module ?"
                                        class="px-3 py-1.5 text-sm rounded-md border border-red-300 text-red-700 hover:bg-red-50">
                                    Supprimer
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <p class="p-6 text-center text-gray-500 dark:text-gray-400">Aucun module.</p>
            @endforelse
        </div>
    </div>
</div>
