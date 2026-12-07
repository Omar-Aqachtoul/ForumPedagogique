<div class="py-8">
    <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 sm:p-8">
            <div class="pointer-events-none absolute -top-24 left-1/2 h-48 w-72 -translate-x-1/2 rounded-full bg-indigo-600/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6 text-indigo-400" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />
                    </svg>
                </span>

                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Reports to review</h1>
                    <p class="mt-1 text-sm text-slate-400">Handle flagged threads and keep the forum healthy.</p>
                </div>
            </div>
        </div>

        {{-- Reports list --}}
        <div class="divide-y divide-slate-800 overflow-hidden rounded-2xl border border-slate-800 bg-slate-900">
            @forelse ($reports as $report)
                @php
                    $badgeClasses = match (true) {
                        $report->thread->isHidden() => 'bg-amber-500/10 text-amber-300 ring-amber-500/20',
                        $report->thread->isLocked() => 'bg-rose-500/10 text-rose-300 ring-rose-500/20',
                        default => 'bg-emerald-500/10 text-emerald-300 ring-emerald-500/20',
                    };
                @endphp

                <div wire:key="report-{{ $report->id }}" class="space-y-3 p-5">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="inline-flex items-center rounded-full bg-indigo-500/10 px-2.5 py-0.5 font-medium text-indigo-300 ring-1 ring-inset ring-indigo-500/20">
                            {{ $report->thread->module->name }}
                        </span>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-medium ring-1 ring-inset {{ $badgeClasses }}">
                            {{ $report->thread->status->label() }}
                        </span>
                    </div>

                    <a href="{{ route('forum.threads.show', $report->thread) }}" wire:navigate
                       class="block rounded-md text-base font-semibold text-white transition hover:text-indigo-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                        {{ $report->thread->title }}
                    </a>

                    <p class="whitespace-pre-line break-words rounded-xl border border-slate-800 bg-slate-950 px-4 py-3 text-sm leading-6 text-slate-300">{{ $report->reason }}</p>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs text-slate-400">
                            Reported by <span class="font-medium text-slate-200">{{ $report->reporter->name }}</span> · {{ $report->created_at->diffForHumans() }}
                        </span>

                        <button type="button" wire:click="resolve({{ $report->id }})"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            Mark as resolved
                        </button>
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center px-6 py-14 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6 text-emerald-400" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                    <p class="mt-4 text-sm font-medium text-slate-300">No pending reports.</p>
                    <p class="mt-1 text-sm text-slate-500">Everything is clear for now.</p>
                </div>
            @endforelse
        </div>

        <div class="text-slate-300">
            {{ $reports->links() }}
        </div>
    </div>
</div>
