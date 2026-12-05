<?php

namespace App\Livewire;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class AdminUsers extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public string $notice = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', User::class);
    }

    public function hydrate(): void
    {
        Gate::authorize('viewAny', User::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function changeRole(int $userId, string $role): void
    {
        $target = User::findOrFail($userId);

        Gate::authorize('updateRole', $target);

        $newRole = Role::tryFrom($role);
        abort_if($newRole === null, 422);

        $target->forceFill(['role' => $newRole])->save();

        $this->notice = "Le rôle de {$target->name} est maintenant : {$newRole->label()}.";
    }

    public function render()
    {
        $term = trim($this->search);

        return view('livewire.admin-users', [
            'roles' => Role::cases(),
            'users' => User::query()
                ->when($term !== '', fn ($q) => $q->where(
                    fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")
                ))
                ->orderBy('name')
                ->paginate(15),
        ]);
    }
}
