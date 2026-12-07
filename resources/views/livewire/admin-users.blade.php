<div class="py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Gestion des utilisateurs</h1>

        @if ($notice)
            <div class="p-3 rounded-md bg-green-50 text-green-800 text-sm">{{ $notice }}</div>
        @endif

        <input type="search" wire:model.live.debounce.400ms="search" placeholder="Rechercher par nom ou e-mail..."
               class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead>
                    <tr class="text-left text-xs uppercase text-gray-500 dark:text-gray-400">
                        <th class="px-4 py-3">Nom</th>
                        <th class="px-4 py-3">E-mail</th>
                        <th class="px-4 py-3">Rôle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm text-gray-800 dark:text-gray-200">
                    @foreach ($users as $user)
                        <tr wire:key="user-{{ $user->id }}">
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <select wire:change="changeRole({{ $user->id }}, $event.target.value)"
                                        @cannot('updateRole', $user) disabled @endcannot
                                        class="rounded-md border-gray-300 shadow-sm text-sm dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->value }}" @selected($user->role === $role)>
                                            {{ $role->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @cannot('updateRole', $user)
                                    <span class="ms-2 text-xs text-gray-500 dark:text-gray-400">(vous)</span>
                                @endcannot
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</div>
