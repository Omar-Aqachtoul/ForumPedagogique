<?php

namespace App\Livewire;

use App\Models\Report;
use App\Models\Thread;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ReportList extends Component
{
    use WithPagination;

    public function mount(): void
    {
        Gate::authorize('viewReports', Thread::class);
    }

    public function hydrate(): void
    {
        Gate::authorize('viewReports', Thread::class);
    }

    public function resolve(int $reportId): void
    {
        Gate::authorize('viewReports', Thread::class);

        $report = Report::whereNull('resolved_at')->findOrFail($reportId);
        $report->resolve(auth()->user());
    }

    public function render()
    {
        return view('livewire.report-list', [
            'reports' => Report::whereNull('resolved_at')
                ->with(['thread.module', 'reporter'])
                ->latest()
                ->paginate(10),
        ]);
    }
}
