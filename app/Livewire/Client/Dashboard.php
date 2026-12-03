<?php

namespace App\Livewire\Client;

use App\Models\Project;
use App\Models\TaskComment;
use App\Services\ClientTaskService;
use App\Services\TimesheetService;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Client portal home: tasks at a glance (counts, overview chart, recent activity), this month's timesheet
 * summary, and each project's timesheet for review and approval.
 */
class Dashboard extends Component
{
    /** How far back "Completed" and "Recent activity" look: 1 = today, 7 … 365 days, 0 = all time. */
    #[Url] public int $days = 14;
    public const PERIODS = [1 => 'Today', 7 => 'Last 7 days', 14 => 'Last 14 days', 30 => 'Last 30 days', 60 => 'Last 60 days', 90 => 'Last 90 days', 365 => 'Last 12 months', 0 => 'All time'];
    /** 0 = all projects */
    #[Url] public int $project = 0;

    public function mount(): void
    {
        abort_unless(auth()->user()?->client_id, 403);
        if (! array_key_exists($this->days, self::PERIODS)) $this->days = 14;
    }

    public function updatedDays(): void
    {
        if (! array_key_exists($this->days, self::PERIODS)) $this->days = 14;
    }

    public function render(TimesheetService $timesheets, ClientTaskService $clientTasks)
    {
        $user = auth()->user();
        $month = today()->format('Y-m');
        $lastMonth = today()->subMonthNoOverflow()->format('Y-m');
        $all = Project::where('client_id', $user->client_id)->orderBy('name')->get();
        $projects = $all->when($this->project, fn ($c, $id) => $c->where('id', $id))->values()
            ->map(fn ($p) => ['project' => $p, 'now' => $timesheets->summary($p, $month, true), 'last' => $timesheets->summary($p, $lastMonth, true)]);

        // Tasks: current state, plus what was completed lately.
        $base = $clientTasks->tasksFor($user)->when($this->project, fn ($q, $id) => $q->where('project_id', $id));
        $since = match (true) { $this->days === 0 => null, $this->days === 1 => today()->startOfDay(), default => now()->subDays($this->days) };
        $by = (clone $base)->selectRaw('status, COUNT(*) AS n')->groupBy('status')->pluck('n', 'status');
        $overdue = (clone $base)->where('status', '!=', 'completed')->whereDate('due_on', '<', today())->count();
        $total = (int) $by->sum();
        $done = (int) ($by['completed'] ?? 0);
        $stats = [
            'open' => $total - $done,
            'in_progress' => (int) ($by['in_progress'] ?? 0),
            'overdue' => $overdue,
            'completed_recent' => (clone $base)->where('status', 'completed')->when($since, fn ($q) => $q->where('completed_at', '>=', $since))->count(),
            'todo' => (int) ($by['todo'] ?? 0),
            'on_hold' => (int) ($by['on_hold'] ?? 0),
            'completed' => $done,
            'total' => $total,
            'percent' => $total ? (int) round($done / $total * 100) : 0,
        ];

        // Recent activity: tasks completed and comments (last N days), newest first.
        $completed = (clone $base)->where('status', 'completed')->when($since, fn ($q) => $q->where('completed_at', '>=', $since))->latest('completed_at')->limit(8)->get()
            ->map(fn ($t) => ['at' => $t->completed_at, 'task' => $t, 'text' => 'Completed', 'kind' => 'done']);
        $comments = ClientTaskService::ready()
            ? TaskComment::with(['author', 'task'])->where('visible_to_client', true)->when($since, fn ($q) => $q->where('created_at', '>=', $since))->whereIn('task_id', (clone $base)->select('tasks.id'))->latest('id')->limit(8)->get()
                ->map(fn ($c) => ['at' => $c->created_at, 'task' => $c->task, 'text' => ($c->author?->name ?? 'Someone').': '.Str::limit($c->body, 70), 'kind' => 'comment'])
            : collect();
        $activity = $completed->concat($comments)->sortByDesc('at')->take(6)->values();

        // Timesheet summary: this month over the projects shown; "approved" is last month's approved billable time.
        $summary = [
            'worked' => (int) $projects->sum(fn ($r) => $r['now']['worked_minutes'] ?? 0),
            'billable' => (int) $projects->sum(fn ($r) => $r['now']['billable_minutes'] ?? 0),
            'lines' => (int) $projects->sum(fn ($r) => $r['now']['entries'] ?? 0),
            'approved_prev' => (int) $projects->sum(fn ($r) => ($r['last']['approved_at'] ?? null) ? ($r['last']['billable_minutes'] ?? 0) : 0),
        ];

        // What needs the client now: timesheet lines to review / months to approve, open objections, invoices due, overdue tasks.
        $todo = [];
        foreach ($projects as $row) {
            foreach (['now' => $month, 'last' => $lastMonth] as $key => $m) {
                $sm = $row[$key];
                if (! $sm['entries'] || $sm['approved_at']) continue;
                $left = $sm['entries'] - ($sm['approved_lines'] ?? 0);
                $label = $row['project']->name.' · '.\Illuminate\Support\Carbon::createFromFormat('Y-m', $m)->format('F Y');
                $todo[] = ['icon' => 'clock', 'tone' => 'amber', 'title' => $label, 'text' => ($sm['open_objections'] ? $sm['open_objections'].' open objection(s) waiting for the team' : ($left > 0 ? $left.' timesheet '.($left === 1 ? 'line' : 'lines').' to review' : 'Ready for your approval')), 'url' => route('client.timesheet', ['project' => $row['project']->id, 'month' => $m])];
            }
        }
        $customerId = $user->client?->billing_customer_id;
        $due = $customerId ? \App\Models\BillingInvoice::with(['items.tax', 'payments', 'creditNotes'])->where('customer_id', $customerId)->where('status', '!=', 'Draft')->get()->filter(fn ($i) => $i->due() > 0.009) : collect();
        if ($due->isNotEmpty()) $todo[] = ['icon' => 'receipt', 'tone' => 'red', 'title' => $due->count().' '.($due->count() === 1 ? 'invoice' : 'invoices').' due', 'text' => '₹'.number_format($due->sum(fn ($i) => $i->due()), 2).' still to pay', 'url' => route('client.invoices')];
        if ($stats['overdue']) $todo[] = ['icon' => 'alert', 'tone' => 'red', 'title' => $stats['overdue'].' overdue '.($stats['overdue'] === 1 ? 'task' : 'tasks'), 'text' => 'Past their due date', 'url' => route('client.tasks', ['due' => 'overdue', 'project' => $this->project ?: null])];

        return view('livewire.client.dashboard', ['todo' => array_slice($todo, 0, 6)] + ['projects' => $projects, 'allProjects' => $all, 'month' => $month, 'stats' => $stats, 'activity' => $activity, 'summary' => $summary, 'periods' => self::PERIODS])
            ->layout('layouts.client')->title('Dashboard');
    }
}
