<div class="py-8">
    <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 sm:p-8">
            <div class="pointer-events-none absolute -top-24 left-1/2 h-48 w-72 -translate-x-1/2 rounded-full bg-indigo-600/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6 text-indigo-400" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </span>

                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">User management</h1>
                    <p class="mt-1 text-sm text-slate-400">Search members and manage their roles.</p>
                </div>
            </div>
        </div>

        @if ($notice)
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-300">
                {{ $notice }}
            </div>
        @endif

        {{-- Search --}}
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 text-slate-500" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>
            <input type="search" wire:model.live.debounce.400ms="search"
                   placeholder="Search by name or email..."
                   aria-label="Search users"
                   class="block w-full rounded-xl border-slate-700 bg-slate-950 ps-11 text-slate-100 placeholder-slate-500 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>

        {{-- Users table --}}
        <div class="overflow-x-auto rounded-2xl border border-slate-800 bg-slate-900">
            <table class="min-w-full divide-y divide-slate-800">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-slate-400">
                        <th scope="col" class="px-5 py-3.5 font-semibold">Name</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Email</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-sm text-slate-200">
                    @foreach ($users as $user)
                        <tr wire:key="user-{{ $user->id }}" class="transition hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-800 text-xs font-semibold uppercase text-indigo-300" aria-hidden="true">
                                        {{ mb_substr($user->name, 0, 1) }}
                                    </span>
                                    <span class="font-medium text-white">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">{{ $user->email }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <select wire:change="changeRole({{ $user->id }}, $event.target.value)"
                                            @cannot('updateRole', $user) disabled @endcannot
                                            aria-label="Role of {{ $user->name }}"
                                            class="rounded-xl border-slate-700 bg-slate-950 text-sm text-slate-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-50">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->value }}" @selected($user->role === $role)>
                                                {{ $role->label() }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @cannot('updateRole', $user)
                                        <span class="text-xs text-slate-500">(you)</span>
                                    @endcannot
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-slate-300">
            {{ $users->links() }}
        </div>
    </div>
</div>
