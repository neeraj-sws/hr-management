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
    /** How far back "Completed" and "Recent activity" look: 7, 14 or 30 days. */
    #[Url] public int $days = 14;
    /** 0 = all projects */
    #[Url] public int $project = 0;

    public function mount(): void
    {
        abort_unless(auth()->user()?->client_id, 403);
        if (! in_array($this->days, [7, 14, 30], true)) $this->days = 14;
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
        $since = now()->subDays($this->days);
        $by = (clone $base)->selectRaw('status, COUNT(*) AS n')->groupBy('status')->pluck('n', 'status');
        $overdue = (clone $base)->where('status', '!=', 'completed')->whereDate('due_on', '<', today())->count();
        $total = (int) $by->sum();
        $done = (int) ($by['completed'] ?? 0);
        $stats = [
            'open' => $total - $done,
            'in_progress' => (int) ($by['in_progress'] ?? 0),
            'overdue' => $overdue,
            'completed_recent' => (clone $base)->where('status', 'completed')->where('completed_at', '>=', $since)->count(),
            'todo' => (int) ($by['todo'] ?? 0),
            'on_hold' => (int) ($by['on_hold'] ?? 0),
            'completed' => $done,
            'total' => $total,
            'percent' => $total ? (int) round($done / $total * 100) : 0,
        ];

        // Recent activity: tasks completed and comments (last N days), newest first.
        $completed = (clone $base)->where('status', 'completed')->where('completed_at', '>=', $since)->latest('completed_at')->limit(8)->get()
            ->map(fn ($t) => ['at' => $t->completed_at, 'task' => $t, 'text' => 'Completed', 'kind' => 'done']);
        $comments = ClientTaskService::ready()
            ? TaskComment::with(['author', 'task'])->where('visible_to_client', true)->where('created_at', '>=', $since)->whereIn('task_id', (clone $base)->select('tasks.id'))->latest('id')->limit(8)->get()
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

        return view('livewire.client.dashboard', ['projects' => $projects, 'allProjects' => $all, 'month' => $month, 'stats' => $stats, 'activity' => $activity, 'summary' => $summary])
            ->layout('layouts.client')->title('Dashboard');
    }
}
