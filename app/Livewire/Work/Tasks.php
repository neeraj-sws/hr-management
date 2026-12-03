<?php

namespace App\Livewire\Work;

use App\Livewire\Concerns\InteractsWithHr;
use App\Models\AttendanceEmployee;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskTimeEntry;
use App\Services\HrWorkflowService;
use App\Services\WorkService;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Livewire\Concerns\WithPaginationNoUrl as WithPagination;

/** "Tasks" (assign/manage team work) and "My Tasks" (own work + timer) share this page. */
class Tasks extends Component
{
    use InteractsWithHr, WithPagination, WithFileUploads;

    #[Locked] public bool $mine = false;
    #[Url] public string $search = '';
    /** '' = all tasks: completed work stays in the list with a Completed badge (open work first). */
    #[Url] public string $status = '';
    #[Url] public string $priority = '';
    #[Url] public ?int $client = null;
    #[Url] public ?int $project = null;
    #[Url] public ?int $assignee = null;
    #[Url] public string $due = '';
    /** Custom due-date range (used when $due = 'custom'). */
    #[Url] public string $dueFrom = '';
    #[Url] public string $dueTo = '';
    /** newest (default) | due | priority — open work always comes before completed work. */
    #[Url] public string $sort = 'newest';
    /** list (table, 20 a page) | board (Kanban columns by status, up to 400 tasks) */
    #[Url] public string $layout = 'list';

    public bool $showForm = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $description = '';
    public ?int $projectId = null;
    public ?int $assigneeId = null;
    public string $taskPriority = 'normal';
    public string $taskStatus = 'todo';
    public string $estimatedHours = '';
    public string $taskProgress = '';
    public string $dueOn = '';
    public string $workDate = '';
    public ?int $parentId = null;
    /** Task whose view opened the form ("+ Add subtask"); shown again after saving/cancelling. */
    public ?int $returnToId = null;
    #[Url(as: 'task')] public ?int $openId = null;
    public string $comment = '';
    /** The new comment is shown to the client in the portal (otherwise internal). */
    public bool $commentForClient = false;
    public ?int $replyTo = null;
    public string $reply = '';
    public ?int $editingComment = null;
    public string $editBody = '';
    /** Documents chosen in the form (Excel, Word, PDF, images …). */
    public array $uploads = [];
    /** "To timesheet": the task, the day and the minutes to put on its project's timesheet. */
    public ?int $tsTaskId = null;
    public string $tsDate = '';
    public string $tsMinutes = '';

    public function mount(): void
    {
        $this->mine = request()->routeIs('work.my-tasks');
    }

    public function updated($property): void
    {
        if (in_array($property, ['search', 'status', 'priority', 'client', 'project', 'assignee', 'due', 'dueFrom', 'dueTo'], true)) $this->resetPage();
        if ($property === 'due' && $this->due !== 'custom') $this->reset('dueFrom', 'dueTo');
        // Picking another client clears a project that belongs to someone else.
        if ($property === 'client' && $this->project && $this->client && ! Project::whereKey($this->project)->where('client_id', $this->client)->exists()) $this->project = null;
    }

    private function canAssign(): bool
    {
        // Team leads (anyone with direct reports) can assign to their team, even without the global permission.
        return $this->user()->canAny(['tasks.manage', 'hr.manage']) || $this->isManager();
    }

    /** True when the signed-in user's employee has at least one direct report. */
    private function isManager(): bool
    {
        $own = $this->ownEmployee();

        return $own !== null && $own->directReports()->exists();
    }

    /** Employees can add their own tasks from My Tasks (the assignee is always themselves). */
    private function canAddOwn(): bool
    {
        return $this->mine && $this->ownEmployee() !== null;
    }

    public function create(?int $parentId = null): void
    {
        abort_unless($this->canAssign() || $this->canAddOwn(), 403);
        $this->resetForm();
        $this->projectId = $this->project;
        if ($this->mine) { $this->assigneeId = $this->ownEmployee()?->id; $this->workDate = today()->toDateString(); }
        if ($parentId) {
            $parent = $this->visibleTasks()->findOrFail($parentId);
            $this->parentId = $parent->id; $this->projectId = $parent->project_id; $this->assigneeId ??= $parent->assignee_id;
            // The task view is closed while the form is open (two stacked modals hid the form), and reopened afterwards.
            $this->returnToId = $this->openId;
            $this->openId = null;
        }
        $this->showForm = true;
    }

    public function open(int $id): void
    {
        $this->openId = $this->visibleTasks()->findOrFail($id)->id;
        $this->reset('comment', 'commentForClient', 'replyTo', 'reply', 'editingComment', 'editBody');
        $this->resetValidation();
    }

    public function addComment(WorkService $work): void
    {
        $this->validate(['comment' => ['required', 'string', 'max:4000']], ['comment.required' => 'Write a comment first.']);
        $work->addComment(Task::findOrFail($this->openId), $this->user(), $this->comment, $this->commentForClient);
        $this->toast($this->commentForClient ? 'Comment added — the client can see it.' : 'Internal comment added.');
        $this->reset('comment', 'commentForClient');
    }

    public function startReply(int $commentId): void
    {
        $this->replyTo = $commentId;
        $this->reply = '';
        $this->resetValidation();
    }

    /** A reply goes to the same audience as the comment it answers (client or internal). */
    public function addReply(WorkService $work): void
    {
        $this->validate(['reply' => ['required', 'string', 'max:4000']], ['reply.required' => 'Write a reply first.']);
        $parent = \App\Models\TaskComment::where('task_id', $this->openId)->findOrFail($this->replyTo);
        $work->addComment(Task::findOrFail($this->openId), $this->user(), $this->reply, (bool) ($parent->visible_to_client ?? false), $parent->id);
        $this->reset('replyTo', 'reply');
        $this->toast('Reply added.');
    }

    /** Own comments only, on a task this person can see. */
    private function ownComment(int $id): \App\Models\TaskComment
    {
        $task = $this->visibleTasks()->findOrFail((int) $this->openId);

        return \App\Models\TaskComment::where('task_id', $task->id)->where('user_id', auth()->id())->findOrFail($id);
    }

    public function startEdit(int $id): void
    {
        $this->editBody = $this->ownComment($id)->body;
        $this->editingComment = $id;
        $this->resetValidation();
    }

    public function saveEdit(\App\Services\ClientTaskService $clientTasks): void
    {
        $clientTasks->editComment($this->ownComment((int) $this->editingComment), $this->user(), $this->editBody);
        $this->reset('editingComment', 'editBody');
        $this->toast('Comment updated.');
    }

    public function deleteComment(int $id, \App\Services\ClientTaskService $clientTasks): void
    {
        $clientTasks->deleteComment($this->ownComment($id), $this->user());
        $this->toast('Comment deleted.');
    }

    /** Board drag and drop: the card was dropped in another status column. */
    public function moveTask(int|string $id, int $position = 0, ?string $status = null): void
    {
        if ($status === null) return;
        $task = $this->visibleTasks()->findOrFail((int) $id);
        $own = $this->ownEmployee();
        abort_unless($this->canAssign() || ($own && $task->assignee_id === $own->id), 403);
        if ($task->status === $status) return;
        app(WorkService::class)->changeStatus($task, $status, $this->user());
        $labels = ['todo' => 'To do', 'in_progress' => 'In progress', 'on_hold' => 'On hold', 'completed' => 'Completed'];
        $this->toast('"'.\Illuminate\Support\Str::limit($task->title, 40).'" moved to '.($labels[$status] ?? $status).'.');
    }

    /** Shows a task to the client in the portal, or hides it again (managers). */
    public function toggleClient(int $id, \App\Services\ClientTaskService $clientTasks): void
    {
        abort_unless($this->canAssign() && ! $this->mine, 403);
        $task = $this->visibleTasks()->with('project')->findOrFail($id);
        $clientTasks->setVisible($task, ! $task->visible_to_client, $this->user());
        $this->toast($task->visible_to_client ? 'Shown to the client in the portal.' : 'Hidden from the client.');
    }

    public function edit(int $id): void
    {
        $task = $this->visibleTasks()->findOrFail($id);
        abort_unless($this->canAssign() || ($this->canAddOwn() && $task->created_by === auth()->id()), 403);
        $this->resetForm();
        $this->fill(['editingId' => $task->id, 'title' => $task->title, 'description' => (string) $task->description, 'projectId' => $task->project_id, 'assigneeId' => $task->assignee_id, 'taskPriority' => $task->priority, 'taskStatus' => $task->status, 'estimatedHours' => $task->estimated_hours !== null ? (string) (float) $task->estimated_hours : '', 'taskProgress' => $task->progress !== null ? (string) $task->progress : '', 'dueOn' => (string) $task->due_on?->toDateString(), 'workDate' => (string) $task->work_date?->toDateString(), 'parentId' => $task->parent_id, 'showForm' => true]);
    }

    public function save(WorkService $work): void
    {
        abort_unless($this->canAssign() || $this->canAddOwn(), 403);
        if (! $this->canAssign()) $this->assigneeId = $this->ownEmployee()?->id; // own tasks only
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'projectId' => ['nullable', 'exists:projects,id'],
            'assigneeId' => ['required', 'exists:attendance_employees,id'],
            'taskPriority' => ['required', 'in:'.implode(',', WorkService::PRIORITIES)],
            'taskStatus' => ['required', 'in:'.implode(',', WorkService::STATUSES)],
            'estimatedHours' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'taskProgress' => ['nullable', 'integer', 'min:0', 'max:100'],
            'dueOn' => ['nullable', 'date'],
            'workDate' => ['nullable', 'date', 'before_or_equal:today'],
            'parentId' => ['nullable', 'exists:tasks,id'],
            'uploads' => ['array', 'max:10'],
            'uploads.*' => ['file', 'max:10240', 'mimes:xlsx,xls,csv,doc,docx,pdf,ppt,pptx,txt,png,jpg,jpeg,webp,zip'],
        ], ['uploads.*.max' => 'Each document can be up to 10 MB.', 'uploads.*.mimes' => 'Allowed: Excel, Word, PowerPoint, PDF, text, images or a zip.'], ['uploads.*' => 'document', 'workDate' => 'work date', 'parentId' => 'parent task', 'assigneeId' => 'assignee', 'projectId' => 'project', 'estimatedHours' => 'estimated hours', 'dueOn' => 'due date']);
        $task = $this->editingId ? $this->visibleTasks()->findOrFail($this->editingId) : null;
        if ($task && ! $this->canAssign() && $task->created_by !== auth()->id()) abort(403);
        $saved = $work->saveTask($task, ['work_date' => $this->workDate ?: null, 'parent_id' => $this->parentId ?: null, 'title' => $this->title, 'description' => $this->description ?: null, 'project_id' => $this->projectId ?: null, 'assignee_id' => $this->assigneeId, 'priority' => $this->taskPriority, 'status' => $this->taskStatus, 'estimated_hours' => $this->estimatedHours === '' ? null : $this->estimatedHours, 'progress' => $this->taskProgress === '' ? null : (int) $this->taskProgress, 'due_on' => $this->dueOn ?: null], $this->user());
        foreach ($this->uploads as $file) {
            $saved->attachments()->create(['name' => mb_substr($file->getClientOriginalName(), 0, 250), 'path' => $file->store('tasks/'.$saved->id, 'local'), 'mime' => $file->getMimeType(), 'size' => (int) $file->getSize(), 'uploaded_by' => auth()->id()]);
        }
        $this->uploads = [];
        $this->toast($this->editingId ? 'Task updated.' : ($this->parentId ? 'Subtask added.' : 'Task assigned.'));
        $this->closeModal();
    }

    /** Changes a task's due date right from the list (managers, or whoever created the task); kept in the task history. */
    public function updateDue(int $taskId, string $date): void
    {
        $task = $this->visibleTasks()->findOrFail($taskId);
        abort_unless(($this->canAssign() && ! $this->mine) || ($this->canAddOwn() && $task->created_by === auth()->id()), 403);
        $date = trim($date);
        if ($date !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) { $this->toast('Pick a valid date.', 'error'); return; }
        $before = $task->due_on?->toDateString();
        $task->update(['due_on' => $date === '' ? null : $date]);
        $task->increment('server_version');
        app(\App\Services\AuditLogger::class)->record('task.due_changed', $task, ['from' => $before, 'to' => $date ?: null]);
        $this->toast($date === '' ? 'Due date removed.' : 'Due date set to '.\Illuminate\Support\Carbon::parse($date)->format('d M Y').'.');
    }

    /** The assignee (or whoever can manage the task) updates its progress %; kept in the task history. */
    public function updateProgress(int $taskId, int $percent): void
    {
        $task = $this->visibleTasks()->findOrFail($taskId);
        $own = $this->ownEmployee();
        abort_unless(($own && $task->assignee_id === $own->id) || $this->canAssign(), 403);
        if ($task->status === 'completed') return;
        $percent = max(0, min(100, $percent));
        $before = $task->progress;
        $task->update(['progress' => $percent, 'status' => $task->status === 'todo' && $percent > 0 ? 'in_progress' : $task->status]);
        $task->increment('server_version');
        app(\App\Services\AuditLogger::class)->record('task.progress_updated', $task, ['from' => $before, 'to' => $percent]);
        $this->toast("Progress set to {$percent}%.");
    }

    public function start(int $taskId, HrWorkflowService $workflow): void
    {
        $task = Task::findOrFail($taskId);
        $workflow->startTask($this->requireEmployee(), $task);
        $this->toast('Timer started for "'.$task->title.'".');
    }

    public function pause(int $taskId, HrWorkflowService $workflow): void
    {
        $employee = $this->requireEmployee();
        $entry = TaskTimeEntry::where('task_id', $taskId)->where('employee_id', $employee->id)->where('status', 'running')->firstOrFail();
        $workflow->stopTaskTimer($employee, $entry);
        $this->toast('Timer paused.');
    }

    public function complete(int $taskId, HrWorkflowService $workflow): void
    {
        $workflow->completeTask($this->requireEmployee(), Task::findOrFail($taskId));
        $this->toast('Task completed. Nice work!');
    }

    public function closeModal(): void
    {
        if ($this->showForm) {
            $this->showForm = false;
            $back = $this->returnToId;
            $this->resetForm();
            if ($back) $this->openId = $back;

            return;
        }
        $this->openId = null;
    }

    /** Opens "To timesheet" for a task: the date defaults to its work / completion day, the time to what was logged (else the estimate). */
    public function openToTimesheet(int $id): void
    {
        abort_unless($this->canAssign() && ! $this->mine, 403);
        $task = $this->visibleTasks()->with('timeEntries')->findOrFail($id);
        $this->tsTaskId = $task->id;
        $this->tsDate = ($task->work_date ?? $task->completed_at ?? today())->toDateString();
        $logged = (int) round($task->timeEntries->sum('duration_seconds') / 60);
        $this->tsMinutes = (string) ($logged ?: (int) round(((float) $task->estimated_hours) * 60) ?: '');
        $this->resetValidation();
    }

    public function saveToTimesheet(\App\Services\TimesheetService $timesheets): void
    {
        abort_unless($this->canAssign() && ! $this->mine, 403);
        $this->validate(['tsDate' => ['required', 'date'], 'tsMinutes' => ['required', 'integer', 'min:1', 'max:1440']], [], ['tsDate' => 'date', 'tsMinutes' => 'minutes']);
        $task = $this->visibleTasks()->with(['project', 'assignee'])->findOrFail($this->tsTaskId);
        $line = $timesheets->addTask($task, $this->tsDate, (int) $this->tsMinutes, $this->user());
        $this->tsTaskId = null;
        $this->toast('Added to the '.$task->project->name.' timesheet ('.\App\Support\Duration::fromMinutes($line->minutes).', '.$line->work_date->format('d M').') — hidden from the client until you show it.');
    }

    /** Removes one document from a task being edited. */
    public function removeAttachment(int $id): void
    {
        $file = \App\Models\TaskAttachment::findOrFail($id);
        $task = $this->visibleTasks()->findOrFail($file->task_id);
        abort_unless($this->canAssign() || ($this->canAddOwn() && $task->created_by === auth()->id()), 403);
        \Illuminate\Support\Facades\Storage::disk('local')->delete($file->path);
        $file->delete();
        $this->toast('Document removed.');
    }

    private function resetForm(): void
    {
        $this->uploads = [];
        $this->reset('editingId', 'title', 'description', 'projectId', 'assigneeId', 'taskPriority', 'taskStatus', 'estimatedHours', 'taskProgress', 'dueOn', 'workDate', 'parentId', 'returnToId');
        $this->resetValidation();
    }

    private function visibleTasks()
    {
        $own = $this->ownEmployee();
        if ($this->mine) return Task::query()->where('assignee_id', $own?->id ?? 0);
        if ($this->user()->canAny(['hr.manage', 'employees.manage'])) return Task::query();

        return Task::query()->whereIn('assignee_id', $this->teamEmployeeIds()->all() ?: [0]);
    }

    public function render(WorkService $work)
    {
        $term = trim($this->search);
        $tasks = $this->visibleTasks()->with(['assignee', 'project', 'timeEntries', 'parent', 'creator'])->with('project.client')->withCount(['subtasks', 'subtasks as subtasks_done_count' => fn ($q) => $q->where('status', 'completed'), 'comments'])
            ->when($term !== '', fn ($q) => $q->where('title', 'like', "%{$term}%"))
            ->when($this->status === 'open', fn ($q) => $q->where('status', '!=', 'completed'))
            ->when($this->status && $this->status !== 'open', fn ($q) => $q->where('status', $this->status))
            ->when($this->priority, fn ($q, $p) => $q->where('priority', $p))
            ->when($this->client, fn ($q, $id) => $q->whereHas('project', fn ($p) => $p->where('client_id', $id)))
            ->when($this->project, fn ($q, $id) => $q->where('project_id', $id))
            ->when(! $this->mine && $this->assignee, fn ($q) => $q->where('assignee_id', $this->assignee))
            ->when($this->due === 'overdue', fn ($q) => $q->where('status', '!=', 'completed')->whereDate('due_on', '<', today()))
            ->when($this->due === 'today', fn ($q) => $q->whereDate('due_on', today()))
            ->when($this->due === 'week', fn ($q) => $q->whereBetween('due_on', [today()->toDateString(), today()->addDays(7)->toDateString()]))
            ->when($this->due === 'custom' && $this->dueFrom, fn ($q) => $q->whereDate('due_on', '>=', $this->dueFrom))
            ->when($this->due === 'custom' && $this->dueTo, fn ($q) => $q->whereDate('due_on', '<=', $this->dueTo))
            ->when($this->due === 'late', fn ($q) => $q->where('status', 'completed')->whereNotNull('due_on')->whereRaw('DATE(completed_at) > due_on'))
            ->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END")
            ->when($this->sort === 'priority', fn ($q) => $q->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'normal' THEN 2 ELSE 3 END")->orderByRaw('due_on IS NULL')->orderBy('due_on'))
            ->when($this->sort === 'due', fn ($q) => $q->orderByRaw('due_on IS NULL')->orderBy('due_on'))
            ->latest('id');
        $tasks = $this->layout === 'board' ? $tasks->limit(400)->get() : $tasks->paginate(20);

        $own = $this->ownEmployee();
        $base = $this->visibleTasks();
        $projectList = Project::when(! $this->mine && ! $this->user()->canAny(['hr.manage', 'employees.manage']), fn ($q) => $q->where('manager_id', $own?->id ?? 0))->orderBy('name')->get(['id', 'name', 'client_id']);

        $opened = $this->openId ? $this->visibleTasks()->with(['assignee', 'project', 'parent', 'subtasks.assignee', 'comments.author', 'timeEntries', 'creator', 'attachments'])->find($this->openId) : null;
        // Completion history: who created, assigned, started, completed or re-opened the task, and when.
        $history = $opened ? \App\Models\AuditLog::with('actor')->where('subject_type', Task::class)->where('subject_id', $opened->id)->where('action', 'like', 'task.%')->where('action', '!=', 'task.commented')->latest('id')->limit(50)->get() : collect();
        $parentChoices = $this->showForm ? $this->visibleTasks()->whereNull('parent_id')->where('status', '!=', 'completed')->when($this->editingId, fn ($q) => $q->whereKeyNot($this->editingId))->orderBy('title')->limit(200)->get(['id', 'title']) : collect();
        $clientReady = \App\Services\ClientTaskService::ready();
        $thread = ! $opened ? collect() : ($clientReady
            ? \App\Models\TaskComment::with(['author', 'replies.author'])->where('task_id', $opened->id)->whereNull('parent_id')->oldest('id')->get()
            : $opened->comments->sortBy('id')->values());
        return $this->page('livewire.work.tasks', [
            'clientReady' => $clientReady,
            'thread' => $thread,
            'tasks' => $tasks,
            'work' => $work,
            'own' => $own,
            'runningTaskId' => $own ? TaskTimeEntry::where('employee_id', $own->id)->where('status', 'running')->value('task_id') : null,
            'counts' => ['total' => (clone $base)->count(), 'todo' => (clone $base)->where('status', 'todo')->count(), 'on_hold' => (clone $base)->where('status', 'on_hold')->count(), 'open' => (clone $base)->where('status', '!=', 'completed')->count(), 'overdue' => (clone $base)->where('status', '!=', 'completed')->whereDate('due_on', '<', today())->count(), 'in_progress' => (clone $base)->where('status', 'in_progress')->count(), 'done_week' => (clone $base)->where('status', 'completed')->where('completed_at', '>=', now()->startOfWeek())->count(), 'completed' => (clone $base)->where('status', 'completed')->count()],
            'history' => $history,
            'projects' => $projectList->when($this->client, fn ($c, $id) => $c->where('client_id', $id))->values(),
            'clients' => \App\Models\Client::whereIn('id', $projectList->pluck('client_id')->filter()->unique())->orderBy('name')->get(['id', 'name']),
            'assignees' => $this->canAssign() ? AttendanceEmployee::where('is_active', true)->when(! $this->user()->canAny(['hr.manage', 'employees.manage']), fn ($q) => $q->whereIn('id', $this->teamEmployeeIds()->all() ?: [0]))->orderBy('name')->get(['id', 'name']) : collect(),
            'canAssign' => $this->canAssign(),
            'canAddOwn' => $this->canAddOwn(),
            'opened' => $opened,
            'parentChoices' => $parentChoices,
            'tsTask' => $this->tsTaskId ? Task::with(['project', 'assignee'])->withSum('timeEntries', 'duration_seconds')->find($this->tsTaskId) : null,
            'tsAlready' => $this->tsTaskId ? (int) \App\Models\TimesheetEntry::where('task_id', $this->tsTaskId)->sum('minutes') : 0,
            'editingFiles' => $this->editingId ? \App\Models\TaskAttachment::where('task_id', $this->editingId)->orderBy('id')->get() : collect(),
        ], $this->mine ? 'My Tasks' : 'Tasks');
    }
}
