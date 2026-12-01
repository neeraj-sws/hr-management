<?php

namespace App\Livewire\Client;

use App\Models\Project;
use App\Services\TimesheetService;
use Livewire\Component;

/** Client portal home: the client's projects with this month's hours and anything waiting for them. */
class Dashboard extends Component
{
    public function render(TimesheetService $timesheets, \App\Services\ClientTaskService $clientTasks)
    {
        $user = auth()->user();
        abort_unless($user?->client_id, 403);
        $month = today()->format('Y-m');
        $projects = Project::where('client_id', $user->client_id)->orderBy('name')->get()
            ->map(fn ($p) => ['project' => $p, 'now' => $timesheets->summary($p, $month, true), 'last' => $timesheets->summary($p, today()->subMonthNoOverflow()->format('Y-m'), true)]);

        // Tasks at a glance, and what happened lately: tasks completed and new comments from the team (last 14 days).
        $base = $clientTasks->tasksFor($user);
        $taskCounts = ['open' => (clone $base)->where('status', '!=', 'completed')->count(), 'in_progress' => (clone $base)->where('status', 'in_progress')->count(),
            'overdue' => (clone $base)->where('status', '!=', 'completed')->whereDate('due_on', '<', today())->count(), 'done_week' => (clone $base)->where('status', 'completed')->where('completed_at', '>=', now()->startOfWeek())->count()];
        $since = now()->subDays(14);
        $completed = (clone $base)->where('status', 'completed')->where('completed_at', '>=', $since)->latest('completed_at')->limit(8)->get()
            ->map(fn ($t) => ['at' => $t->completed_at, 'task' => $t, 'text' => 'Completed']);
        $comments = \App\Services\ClientTaskService::ready()
            ? \App\Models\TaskComment::with(['author', 'task'])->where('visible_to_client', true)->where('created_at', '>=', $since)->whereIn('task_id', (clone $base)->select('tasks.id'))->latest('id')->limit(8)->get()
                ->map(fn ($c) => ['at' => $c->created_at, 'task' => $c->task, 'text' => ($c->author?->name ?? 'Someone').': '.\Illuminate\Support\Str::limit($c->body, 70)])
            : collect();
        $activity = $completed->concat($comments)->sortByDesc('at')->take(8)->values();

        return view('livewire.client.dashboard', ['projects' => $projects, 'month' => $month, 'taskCounts' => $taskCounts, 'activity' => $activity])->layout('layouts.client')->title('Dashboard');
    }
}
