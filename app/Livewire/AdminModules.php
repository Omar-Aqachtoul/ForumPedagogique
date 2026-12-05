<?php

namespace App\Livewire;

use App\Models\Module;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class AdminModules extends Component
{
    public string $name = '';

    public string $description = '';

    #[Locked]
    public ?int $editingId = null;

    public string $editName = '';

    public string $editDescription = '';

    public function mount(): void
    {
        Gate::authorize('create', Module::class);
    }

    public function hydrate(): void
    {
        Gate::authorize('create', Module::class);
    }

    public function addModule(): void
    {
        Gate::authorize('create', Module::class);

        $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $slug = Str::slug($this->name);

        if ($slug === '' || Module::where('slug', $slug)->exists()) {
            $this->addError('name', 'Ce nom est invalide ou existe déjà.');

            return;
        }

        Module::create([
            'name' => trim($this->name),
            'slug' => $slug,
            'description' => $this->description !== '' ? $this->description : null,
        ]);

        $this->reset('name', 'description');
    }

    public function startEdit(int $id): void
    {
        $module = Module::findOrFail($id);
        Gate::authorize('update', $module);

        $this->editingId = $module->id;
        $this->editName = $module->name;
        $this->editDescription = (string) $module->description;
    }

    public function cancelEdit(): void
    {
        $this->reset('editingId', 'editName', 'editDescription');
    }

    public function saveEdit(): void
    {
        $module = Module::findOrFail($this->editingId);
        Gate::authorize('update', $module);

        $this->validate([
            'editName' => ['required', 'string', 'min:2', 'max:100'],
            'editDescription' => ['nullable', 'string', 'max:500'],
        ]);

        $module->update([
            'name' => trim($this->editName),
            'description' => $this->editDescription !== '' ? $this->editDescription : null,
        ]);

        $this->cancelEdit();
    }

    public function removeModule(int $id): void
    {
        $module = Module::withCount('threads')->findOrFail($id);
        Gate::authorize('delete', $module);

        if ($module->threads_count > 0) {
            $this->addError(
                'remove',
                "Impossible de supprimer « {$module->name} » : il contient {$module->threads_count} sujet(s)."
            );

            return;
        }

        $module->delete();
    }

    public function render()
    {
        return view('livewire.admin-modules', [
            'modules' => Module::withCount('threads')->orderBy('name')->get(),
        ]);
    }
}
