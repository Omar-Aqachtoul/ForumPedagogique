<?php

namespace App\Livewire;

use App\Enums\ThreadStatus;
use App\Models\Module;
use App\Models\Thread;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ThreadList extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $module = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingModule(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();
        $term = trim($this->search);
        $moduleId = $this->module !== '' ? (int) $this->module : null;

        if ($term !== '') {
            // Recherche plein texte (Scout), avec le filtre des sujets masqués
            $search = Thread::searchFor($term, $user);

            if ($moduleId) {
                $search->where('module_id', $moduleId);
            }

            $threads = $search->orderBy('created_at', 'desc')->paginate(10);
        } else {
            $threads = Thread::query()
                ->when(! $user->isModerator(), fn ($q) => $q->whereIn('status', [
                    ThreadStatus::Visible->value,
                    ThreadStatus::Locked->value,
                ]))
                ->when($moduleId, fn ($q) => $q->where('module_id', $moduleId))
                ->latest()
                ->paginate(10);
        }

        $threads->getCollection()->load(['module', 'author', 'tags']);

        return view('livewire.thread-list', [
            'threads' => $threads,
            'modules' => Module::orderBy('name')->get(),
        ]);
    }
}
