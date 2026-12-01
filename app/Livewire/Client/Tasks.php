<?php

namespace App\Livewire\Client;

use App\Models\AuditLog;
use App\Models\Project;
use App\Models\Task;
use App\Services\ClientTaskService;
use App\Services\WorkService;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Client portal "Tasks": every task of the client's projects in one place (board by status, or a list),
 * with filters; a task opens with its details, progress, history, documents and the discussion.
 */
class Tasks extends Component
{
    public const STATUS_LABELS = ['todo' => 'To do', 'in_progress' => 'In progress', 'on_hold' => 'On hold', 'completed' => 'Completed'];

    #[Url] public string $view = 'board';
    #[Url] public string $search = '';
    #[Url] public ?int $project = null;
    #[Url] public string $status = '';
    #[Url] public string $due = '';
    #[Url] public string $priority = '';
    /** due (soonest first, default) | newest | priority */
    #[Url] public string $sort = 'due';
    /** The Completed column shows the latest 12 unless the client asks for all. */
    public bool $allDone = false;
    #[Url(as: 'task')] public ?int $openId = null;
    public string $comment = '';
    public ?int $replyTo = null;
    public string $reply = '';
    public ?int $editingComment = null;
    public string $editBody = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->client_id, 403);
        if (! in_array($this->view, ['board', 'list'], true)) $this->view = 'board';
        if (! in_array($this->sort, ['due', 'newest', 'priority'], true)) $this->sort = 'due';
    }

    public function clearFilters(): void
    {
        $this->reset('search', 'status', 'due', 'priority', 'sort');
    }

    public function open(int $id, ClientTaskService $tasks): void
    {
        $this->openId = $tasks->findFor(auth()->user(), $id)->id;
        $this->reset('comment', 'replyTo', 'reply', 'editingComment', 'editBody');
        $this->resetValidation();
    }

    public function close(): void
    {
        $this->reset('openId', 'comment', 'replyTo', 'reply', 'editingComment', 'editBody');
    }

    /** Own comments only, on a task the client can see. */
    private function ownComment(int $id, ClientTaskService $tasks): \App\Models\TaskComment
    {
        $task = $tasks->findFor(auth()->user(), (int) $this->openId);

        return \App\Models\TaskComment::where('task_id', $task->id)->where('user_id', auth()->id())->findOrFail($id);
    }

    public function startEdit(int $id, ClientTaskService $tasks): void
    {
        $this->editBody = $this->ownComment($id, $tasks)->body;
        $this->editingComment = $id;
        $this->resetValidation();
    }

    public function saveEdit(ClientTaskService $tasks): void
    {
        $tasks->editComment($this->ownComment((int) $this->editingComment, $tasks), auth()->user(), $this->editBody);
        $this->reset('editingComment', 'editBody');
        $this->dispatch('toast', message: 'Comment updated.', type: 'success');
    }

    public function deleteComment(int $id, ClientTaskService $tasks): void
    {
        $tasks->deleteComment($this->ownComment($id, $tasks), auth()->user());
        $this->dispatch('toast', message: 'Comment deleted.', type: 'success');
    }

    public function startReply(int $commentId): void
    {
        $this->replyTo = $commentId;
        $this->reply = '';
        $this->resetValidation();
    }

    public function addComment(ClientTaskService $tasks): void
    {
        $this->validate(['comment' => ['required', 'string', 'max:4000']], ['comment.required' => 'Write a comment first.']);
        $tasks->clientComment($tasks->findFor(auth()->user(), (int) $this->openId), auth()->user(), $this->comment);
        $this->comment = '';
        $this->dispatch('toast', message: 'Comment posted. The team has been told.', type: 'success');
    }

    public function addReply(ClientTaskService $tasks): void
    {
        $this->validate(['reply' => ['required', 'string', 'max:4000']], ['reply.required' => 'Write a reply first.']);
        $tasks->clientComment($tasks->findFor(auth()->user(), (int) $this->openId), auth()->user(), $this->reply, $this->replyTo);
        $this->reset('replyTo', 'reply');
        $this->dispatch('toast', message: 'Reply posted.', type: 'success');
    }

    public function render(ClientTaskService $tasks, WorkService $work)
    {
        $user = auth()->user();
        $base = $tasks->tasksFor($user);
        $scoped = (clone $base)->when($this->project, fn ($q, $id) => $q->where('project_id', $id));
        $term = trim($this->search);
        $filtered = (clone $base)->with(['project', 'assignee', 'parent'])->withCount(['attachments', 'comments' => fn ($q) => ClientTaskService::ready() ? $q->where('visible_to_client', true) : $q])
            ->when($term !== '', fn ($q) => $q->where('title', 'like', "%{$term}%"))
            ->when($this->project, fn ($q, $id) => $q->where('project_id', $id))
            ->when($this->status === 'open', fn ($q) => $q->where('status', '!=', 'completed'))
            ->when($this->status && $this->status !== 'open', fn ($q) => $q->where('status', $this->status))
            ->when($this->due === 'overdue', fn ($q) => $q->where('status', '!=', 'completed')->whereDate('due_on', '<', today()))
            ->when($this->due === 'week', fn ($q) => $q->where('status', '!=', 'completed')->whereBetween('due_on', [today()->toDateString(), today()->addDays(7)->toDateString()]))
            ->when($this->due === 'none', fn ($q) => $q->whereNull('due_on'))
            ->when(in_array($this->priority, WorkService::PRIORITIES, true), fn ($q) => $q->where('priority', $this->priority))
            ->when($this->sort === 'priority', fn ($q) => $q->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'normal' THEN 2 ELSE 3 END"))
            ->when($this->sort === 'newest', fn ($q) => $q->latest('id'))
            ->when($this->sort !== 'newest', fn ($q) => $q->orderByRaw('due_on IS NULL')->orderBy('due_on'))
            ->orderByDesc('completed_at')->latest('id')
            ->limit(500)->get();

        $opened = $this->openId ? (clone $base)->with(['project', 'assignee', 'parent', 'attachments', 'timeEntries'])->find($this->openId) : null;
        $history = $opened ? AuditLog::with('actor')->where('subject_type', Task::class)->where('subject_id', $opened->id)
            ->whereIn('action', ['task.created', 'task.started', 'task.completed', 'task.reopened', 'task.progress_updated', 'task.due_changed', 'task.status_changed', 'task.shown_to_client'])
            ->latest('id')->limit(30)->get() : collect();

        return view('livewire.client.tasks', [
            'tasks' => $filtered,
            'counts' => [
                'total' => (clone $scoped)->count(),
                'todo' => (clone $scoped)->where('status', 'todo')->count(),
                'in_progress' => (clone $scoped)->where('status', 'in_progress')->count(),
                'on_hold' => (clone $scoped)->where('status', 'on_hold')->count(),
                'completed' => (clone $scoped)->where('status', 'completed')->count(),
                'overdue' => (clone $scoped)->where('status', '!=', 'completed')->whereDate('due_on', '<', today())->count(),
            ],
            'projects' => Project::where('client_id', $user->client_id)->orderBy('name')->get(['id', 'name', 'client_sees_developer']),
            'openByProject' => (clone $base)->where('status', '!=', 'completed')->selectRaw('project_id, COUNT(*) AS n')->groupBy('project_id')->pluck('n', 'project_id'),
            'activeFilters' => (int) ($this->status !== '') + (int) ($this->due !== '') + (int) ($this->priority !== '') + (int) ($this->sort !== 'due'),
            'opened' => $opened,
            'openedSubtasks' => $opened ? (clone $base)->where('parent_id', $opened->id)->get() : collect(),
            'thread' => $opened ? $tasks->clientThread($opened) : collect(),
            'history' => $history,
            'work' => $work,
            'labels' => self::STATUS_LABELS,
        ])->layout('layouts.client')->title('Tasks');
    }
}
