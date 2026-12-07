<div class="py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <form wire:submit="save" class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 space-y-4">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Nouveau sujet</h1>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Module</label>
                <select wire:model="moduleId"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
                    <option value="">Choisir un module</option>
                    @foreach ($modules as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                </select>
                @error('moduleId') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Titre</label>
                <input type="text" wire:model="title"
                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
                @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Votre question</label>
                <textarea wire:model="body" rows="6"
                          class="mt-1 w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700"></textarea>
                @error('body') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Étiquettes (séparées par des virgules, 5 au maximum)
                </label>
                <input type="text" wire:model="tagsText" placeholder="cours, exercice"
                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
                @error('tagsText') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                    Publier
                </button>
                <a href="{{ route('forum.index') }}" wire:navigate class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
