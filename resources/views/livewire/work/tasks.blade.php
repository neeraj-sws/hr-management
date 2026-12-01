<div>
    <style>
        .tk-views{display:flex;align-items:center;gap:4px;border-bottom:1px solid var(--line);margin:0 0 14px}
        .tk-view{display:inline-flex;align-items:center;gap:7px;padding:9px 4px;margin-right:14px;border:0;background:none;border-bottom:2px solid transparent;margin-bottom:-1px;font:inherit;font-size:14px;font-weight:600;color:var(--muted);cursor:pointer}
        .tk-view.on{color:var(--navy);border-bottom-color:var(--navy)}
        .tk-board{display:grid;grid-template-columns:repeat(4,minmax(250px,1fr));gap:14px;overflow-x:auto;align-items:start;padding-bottom:4px}
        .tk-col{background:var(--canvas);border-radius:14px;padding:10px}
        .tk-colh{display:flex;align-items:center;gap:8px;background:#fff;border:1px solid var(--line);border-radius:10px;padding:9px 12px;margin-bottom:10px;font-size:14px;font-weight:650}
        .tk-ring{width:13px;height:13px;border-radius:50%;border:2.5px solid currentColor;flex:none}
        .tk-num{font-size:11px;font-weight:700;border-radius:6px;padding:1px 7px;background:var(--blue-soft);color:var(--blue)}
        .tk-card{background:#fff;border:1px solid var(--line);border-radius:12px;margin-bottom:10px;transition:border-color .15s,box-shadow .15s}
        .tk-card:hover{border-color:#c9d4e5;box-shadow:0 4px 14px rgba(16,30,54,.07)}
        .tk-open{display:block;width:100%;text-align:left;background:none;border:0;padding:13px 14px 11px;cursor:pointer;font:inherit;color:inherit}
        .tk-tags{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:9px}
        .tk-tag{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;border-radius:6px;padding:2px 8px;line-height:1.5;white-space:nowrap}
        .tk-tag.proj{background:var(--violet-soft);color:var(--violet)}
        .tk-tag.p-low{background:var(--line-2);color:var(--ink-2)}.tk-tag.p-normal{background:var(--blue-soft);color:var(--blue)}.tk-tag.p-high{background:var(--amber-soft);color:var(--amber)}.tk-tag.p-urgent{background:var(--red-soft);color:var(--red)}
        .tk-tag i{width:6px;height:6px;border-radius:50%;background:currentColor;display:inline-block}
        .tk-card h5{font-size:14.5px;font-weight:650;margin:0;line-height:1.35;color:var(--ink)}
        .tk-bar{height:5px;background:var(--line-2);border-radius:99px;margin-top:10px;overflow:hidden}.tk-bar span{display:block;height:100%;background:var(--blue)}
        .tk-foot{display:flex;align-items:center;justify-content:space-between;gap:8px;border-top:1px solid var(--line-2);margin-top:11px;padding-top:10px;font-size:12px;font-weight:500;color:var(--muted)}
        .tk-av{width:26px;height:26px;border-radius:50%;background:var(--blue-soft);color:var(--blue);font-size:10.5px;font-weight:700;display:grid;place-items:center}
        .tk-meta{display:flex;align-items:center;gap:10px;white-space:nowrap}.tk-meta span{display:inline-flex;align-items:center;gap:3px}
        .tk-late{color:var(--red);font-weight:600}
        .tk-act{display:flex;gap:6px;padding:0 14px 12px}
        .tk-empty{font-size:12.5px;color:var(--faint);text-align:center;padding:16px 6px}
        @media (max-width:900px){.tk-board{grid-template-columns:repeat(4,78vw)}}
    </style>
    <div class="page-head">
        <div><h1>{{ $mine ? 'My Tasks' : 'Tasks' }}</h1><p>{{ $mine ? 'Your assigned work. Start a timer to log time; breaks and check-out pause it automatically.' : 'Assign and track work across your scope.' }}</p></div>
        <div class="actions">
            @if($mine)<a class="btn" href="{{ route('work.timer') }}"><x-icon name="timer" class="icon-sm" />Task timer</a>@endif
            @if($canAssign && !$mine)<button class="btn btn-primary" wire:click="create"><x-icon name="plus" class="icon-sm" />Assign task</button>@endif
            @if($canAddOwn)<button class="btn btn-primary" wire:click="create"><x-icon name="plus" class="icon-sm" />Add my task</button>@endif
        </div>
    </div>
    <x-errors />
    {{-- Status cards: clicking one filters the list (Overdue = open tasks past their due date). --}}
    @php($statusCards = [
        ['label' => 'All', 'count' => $counts['total'], 'tone' => 'navy', 'active' => $status === '' && $due !== 'overdue', 'click' => "\$set('due', ''); \$set('status', '')"],
        ['label' => 'To do', 'count' => $counts['todo'], 'tone' => 'blue', 'active' => $status === 'todo', 'click' => "\$set('due', ''); \$set('status', 'todo')"],
        ['label' => 'In progress', 'count' => $counts['in_progress'], 'tone' => 'green', 'active' => $status === 'in_progress', 'click' => "\$set('due', ''); \$set('status', 'in_progress')"],
        ['label' => 'On hold', 'count' => $counts['on_hold'], 'tone' => 'amber', 'active' => $status === 'on_hold', 'click' => "\$set('due', ''); \$set('status', 'on_hold')"],
        ['label' => 'Overdue', 'count' => $counts['overdue'], 'tone' => 'red', 'active' => $due === 'overdue', 'click' => "\$set('status', ''); \$set('due', 'overdue')"],
        ['label' => 'Completed', 'count' => $counts['completed'], 'tone' => 'gray', 'active' => $status === 'completed', 'click' => "\$set('due', ''); \$set('status', 'completed')"],
    ])
    <x-status-cards label="Tasks by status" :items="$statusCards" />
    <section class="card">
        <div class="toolbar">
            <label class="field grow"><span>Search</span><input type="search" wire:model.live.debounce.300ms="search" placeholder="Task title"></label>
            <label class="field"><span>Status</span><select wire:model.live="status"><option value="">All (open first)</option><option value="open">Open</option><option value="todo">To do</option><option value="in_progress">In progress</option><option value="on_hold">On hold</option><option value="completed">Completed</option></select></label>
            <label class="field"><span>Priority</span><select wire:model.live="priority"><option value="">Any</option><option value="urgent">Urgent</option><option value="high">High</option><option value="normal">Normal</option><option value="low">Low</option></select></label>
            <label class="field"><span>Project</span><select wire:model.live="project"><option value="">Any</option>@foreach($projects as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></label>
            @if(!$mine && $assignees->isNotEmpty())<label class="field"><span>Assignee</span><select wire:model.live="assignee"><option value="">Anyone</option>@foreach($assignees as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></label>@endif
            <label class="field"><span>Due</span><select wire:model.live="due"><option value="">Any time</option><option value="overdue">Overdue</option><option value="today">Due today</option><option value="week">Next 7 days</option><option value="late">Completed late</option><option value="custom">Custom dates…</option></select></label>
            <label class="field"><span>Sort</span><select wire:model.live="sort"><option value="newest">Newest first</option><option value="due">Due date</option><option value="priority">Priority</option></select></label>
            @if($due === 'custom')<label class="field"><span>Due from</span><input type="date" wire:model.live="dueFrom"></label><label class="field"><span>Due to</span><input type="date" wire:model.live="dueTo"></label>@endif
        </div>
        <div class="tk-views">
            <button type="button" @class(['tk-view', 'on' => $layout !== 'board']) wire:click="$set('layout', 'list')"><x-icon name="list" class="icon-sm" />List</button>
            <button type="button" @class(['tk-view', 'on' => $layout === 'board']) wire:click="$set('layout', 'board')"><x-icon name="layers" class="icon-sm" />Board</button>
        </div>
        @if($layout === 'board')
        @php($colColor = ['todo' => 'var(--faint)', 'in_progress' => 'var(--blue)', 'on_hold' => 'var(--amber)', 'completed' => 'var(--green)'])
        @php($colLabels = ['todo' => 'To do', 'in_progress' => 'In progress', 'on_hold' => 'On hold', 'completed' => 'Completed'])
        <div class="tk-board">
            @foreach($colLabels as $key => $label)
                @php($col = $tasks->where('status', $key))
                <div class="tk-col">
                    <div class="tk-colh"><span class="tk-ring" style="color:{{ $colColor[$key] }}"></span>{{ $label }}<span class="tk-num">{{ $col->count() }}</span></div>
                    @forelse($col as $task)
                        @php($logged = $work->loggedSeconds($task))
                        @php($pct = $task->progressPercent($logged))
                        <div class="tk-card" wire:key="kb-{{ $task->id }}">
                            <button type="button" class="tk-open" wire:click="open({{ $task->id }})">
                                <div class="tk-tags">@if($task->project)<span class="tk-tag proj">{{ \Illuminate\Support\Str::limit($task->project->name, 22) }}</span>@endif<span class="tk-tag p-{{ $task->priority }}"><i></i>{{ ucfirst((string) $task->priority) }}</span>@if($clientReady && $task->project?->client_id)<span class="tk-tag" style="{{ $task->visible_to_client ? 'background:var(--green-soft);color:var(--green)' : 'background:var(--line-2);color:var(--muted)' }}" title="Client portal">{{ $task->visible_to_client ? 'Client can see' : 'Hidden from client' }}</span>@endif</div>
                                <h5>@if($task->parent)<span class="muted">{{ \Illuminate\Support\Str::limit($task->parent->title, 20) }} › </span>@endif{{ $task->title }}</h5>
                                @if($key !== 'completed' && $pct > 0)<div class="tk-bar"><span style="width: {{ $pct }}%"></span></div>@endif
                                <div class="tk-foot">
                                    <span style="display:inline-flex;align-items:center;gap:7px">@if(! $mine && $task->assignee)<span class="tk-av" title="{{ $task->assignee->name }}">{{ collect(preg_split('/\s+/', trim($task->assignee->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('') }}</span>@endif
                                        @if($key === 'completed' && $task->completed_at)<span>Done {{ $task->completed_at->format('d M') }}</span>@elseif($task->due_on)<span @class(['tk-late' => $task->isOverdue()])>Due {{ $task->due_on->format('d M') }}</span>@else<span>No due date</span>@endif</span>
                                    <span class="tk-meta">@if($runningTaskId === $task->id)<span style="color:var(--green)">● timer</span>@endif<span title="Time logged">@hms($logged)</span>@if($task->comments_count)<span title="Comments"><x-icon name="message" class="icon-sm" />{{ $task->comments_count }}</span>@endif</span>
                                </div>
                            </button>
                            @if($own && $task->assignee_id === $own->id && $task->status !== 'completed')
                                <div class="tk-act">
                                    @if($runningTaskId === $task->id)<button class="btn btn-sm" wire:click="pause({{ $task->id }})"><x-icon name="pause" class="icon-sm" />Pause</button>@else<button class="btn btn-sm btn-primary" wire:click="start({{ $task->id }})"><x-icon name="play" class="icon-sm" />{{ $logged ? 'Resume' : 'Start' }}</button>@endif
                                    <button class="btn btn-sm btn-success" wire:click="complete({{ $task->id }})" wire:confirm="Mark '{{ addslashes($task->title) }}' as completed?"><x-icon name="check" class="icon-sm" />Complete</button>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="tk-empty">No tasks here</div>
                    @endforelse
                </div>
            @endforeach
        </div>
        @if($tasks->count() >= 400)<p class="small muted" style="margin:10px 2px 0">Showing the first 400 tasks. Use the filters to narrow down.</p>@endif
        @else
        <div class="table-wrap"><table class="table">
            <thead><tr><th>Task</th>@unless($mine)<th>Assignee</th>@endunless<th>Priority</th><th>Due</th><th class="num">Est / logged</th><th>Progress</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($tasks as $task)
                @php($logged = $work->loggedSeconds($task))
                <tr wire:key="t-{{ $task->id }}">
                    <td><button type="button" class="linklike" wire:click="open({{ $task->id }})"><strong>@if($task->parent)<span class="muted">{{ \Illuminate\Support\Str::limit($task->parent->title, 25) }} › </span>@endif{{ $task->title }}</strong></button><small>{{ $task->project?->name ?? 'No project' }}@if($task->subtasks_count) · {{ $task->subtasks_done_count }}/{{ $task->subtasks_count }} subtasks @endif @if($task->comments_count) · 💬 {{ $task->comments_count }}@endif @if($task->work_date) · for {{ $task->work_date->format('d M') }}@endif</small>@if($clientReady && $task->project?->client_id)<small>@if($task->visible_to_client)<span style="color:var(--green)">● Client can see</span>@else<span class="muted">○ Hidden from client</span>@endif</small>@endif@if($task->creator && $task->created_by !== $task->assignee?->user_id)<small>Assigned by {{ $task->creator->name }}</small>@endif</td>
                    @unless($mine)<td>{{ $task->assignee?->name }}</td>@endunless
                    <td><x-badge :status="$task->priority" /></td>
                    <td class="nowrap">@if($task->due_on){{ $task->due_on->format('d M Y') }}@if($task->isOverdue())<small style="color:var(--red)">{{ $task->due_on->diffInDays(today()) }} days overdue</small>@elseif($task->wasCompletedLate())<small style="color:var(--amber)">completed late</small>@endif @else — @endif
                        @if(($canAssign && ! $mine) || ($canAddOwn && $task->created_by === auth()->id()))<input type="date" class="input input-sm" style="display:block;margin-top:4px;width:auto" value="{{ $task->due_on?->toDateString() }}" aria-label="Change due date" title="Change due date" x-on:change="$wire.updateDue({{ $task->id }}, $event.target.value)">@endif</td>
                    <td class="num nowrap">{{ $task->estimated_hours !== null ? (float) $task->estimated_hours.'h' : '—' }} / @hms($logged)</td>
                    @php($pct = $task->progressPercent($logged))
                    <td style="min-width:120px"><div class="progress"><span style="width: {{ $pct }}%"></span></div><small>{{ $pct }}%@if($task->progress === null && $task->status !== 'completed') <span class="muted">(auto)</span>@endif</small>
                        @if($task->status !== 'completed' && (($own && $task->assignee_id === $own->id) || ($canAssign && ! $mine)))<select class="input input-sm" aria-label="Set progress" x-on:change="$wire.updateProgress({{ $task->id }}, parseInt($event.target.value))"><option value="">Set %</option>@foreach([0, 10, 25, 50, 75, 90, 100] as $step)<option value="{{ $step }}">{{ $step }}%</option>@endforeach</select>@endif</td>
                    <td><x-badge :status="$task->status">{{ $task->status === 'completed' ? 'Completed' : '' }}</x-badge>@if($task->status === 'completed' && $task->completed_at)<small>{{ $task->completed_at->format('d M Y, h:i A') }}</small>@endif @if($runningTaskId === $task->id)<small style="color:var(--green)">● timer running</small>@endif</td>
                    <td><div class="row-actions">
                        @if($own && $task->assignee_id === $own->id && $task->status !== 'completed')
                            @if($runningTaskId === $task->id)
                                <button class="btn btn-sm" wire:click="pause({{ $task->id }})"><x-icon name="pause" class="icon-sm" />Pause</button>
                            @else
                                <button class="btn btn-sm btn-primary" wire:click="start({{ $task->id }})"><x-icon name="play" class="icon-sm" />{{ $logged ? 'Resume' : 'Start' }}</button>
                            @endif
                            <button class="btn btn-sm btn-success" wire:click="complete({{ $task->id }})" wire:confirm="Mark '{{ addslashes($task->title) }}' as completed?"><x-icon name="check" class="icon-sm" />Complete</button>
                        @endif
                        <button class="btn btn-sm" wire:click="open({{ $task->id }})">Open</button>
                        @if(($canAssign && !$mine) || ($canAddOwn && $task->created_by === auth()->id()))<button class="btn btn-sm" wire:click="edit({{ $task->id }})">Edit</button>@endif
                        @if($clientReady && $canAssign && ! $mine && $task->project?->client_id)<button class="btn btn-sm" wire:click="toggleClient({{ $task->id }})" title="Client portal">{{ $task->visible_to_client ? 'Hide from client' : 'Show to client' }}</button>@endif
                        @if($canAssign && ! $mine && $task->project_id)<button class="btn btn-sm" wire:click="openToTimesheet({{ $task->id }})" title="Put this task on the project's timesheet">To timesheet</button>@endif
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="8"><x-empty title="No tasks match these filters" icon="check-square" /></td></tr>
            @endforelse
            </tbody>
        </table></div>
        {{ $tasks->links() }}
        @endif
    </section>

    @if($showForm)
        <x-modal :title="$editingId ? 'Edit task' : ($parentId ? 'Add subtask' : 'Assign task')" size="lg">
            <form wire:submit="save"><div class="modal-body"><x-errors /><div class="form-grid">
                <x-field label="Title" name="title" full><input wire:model="title"></x-field>
                <x-field label="Description" name="description" full><textarea wire:model="description"></textarea></x-field>
                @if($canAssign && !$mine)<x-field label="Assignee" name="assigneeId"><select wire:model="assigneeId"><option value="">Select employee</option>@foreach($assignees as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></x-field>@endif
                <x-field label="Project" name="projectId"><select wire:model="projectId"><option value="">No project</option>@foreach($projects as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></x-field>
                <x-field label="Priority" name="taskPriority"><select wire:model="taskPriority"><option value="low">Low</option><option value="normal">Normal</option><option value="high">High</option><option value="urgent">Urgent</option></select></x-field>
                <x-field label="Status" name="taskStatus"><select wire:model="taskStatus"><option value="todo">To do</option><option value="in_progress">In progress</option><option value="on_hold">On hold</option><option value="completed">Completed</option></select></x-field>
                <x-field label="Estimated hours" name="estimatedHours"><input type="number" step="0.25" min="0" wire:model="estimatedHours"></x-field>
                <x-field label="Progress %" name="taskProgress" hint="empty = automatic"><input type="number" min="0" max="100" step="5" wire:model="taskProgress"></x-field>
                <x-field label="Due date" name="dueOn"><input type="date" wire:model="dueOn"></x-field>
                @if($mine)<x-field label="Work date" name="workDate" hint="the day this work is for"><input type="date" wire:model="workDate" max="{{ today()->toDateString() }}"></x-field>@endif
                <x-field label="Documents" name="uploads" full hint="Excel, Word, PDF, images … up to 10 files, 10 MB each (optional)">
                    <input type="file" wire:model="uploads" multiple accept=".xlsx,.xls,.csv,.doc,.docx,.pdf,.ppt,.pptx,.txt,.png,.jpg,.jpeg,.webp,.zip">
                    <div wire:loading wire:target="uploads" class="small muted">Uploading…</div>
                    @foreach($uploads as $u)<div class="small">📎 {{ $u->getClientOriginalName() }}</div>@endforeach
                    @foreach($editingFiles as $f)<div class="small" style="display:flex;gap:8px;align-items:center"><a href="{{ route('work.task-file', $f) }}">📎 {{ $f->name }}</a><span class="muted">{{ $f->sizeLabel() }}</span><button type="button" class="linklike" style="color:var(--red)" wire:click="removeAttachment({{ $f->id }})" wire:confirm="Remove this document?">Remove</button></div>@endforeach
                </x-field>
                <x-field label="Subtask of" name="parentId" hint="optional"><select wire:model="parentId"><option value="">— not a subtask —</option>@foreach($parentChoices as $p)<option value="{{ $p->id }}">{{ $p->title }}</option>@endforeach</select></x-field>
            </div></div>
            <div class="modal-foot"><button type="button" class="btn" wire:click="closeModal">Cancel</button><button class="btn btn-primary" wire:loading.attr="disabled">{{ $editingId ? 'Save task' : 'Assign task' }}</button></div></form>
        </x-modal>
    @endif
    @if($opened)
        @php($loggedOpen = $work->loggedSeconds($opened))
        @php($pctOpen = $opened->progressPercent($loggedOpen))
        <x-modal :title="$opened->title" size="lg">
            <div class="modal-body task-view">
                <div class="task-view-head">
                    <div class="pill-row">
                        <x-badge :status="$opened->status">{{ $opened->status === 'completed' ? 'Completed' : '' }}</x-badge>
                        <x-badge :status="$opened->priority" />
                        @if($opened->isOverdue())<x-badge tone="red">{{ $opened->due_on->diffInDays(today()) }} days overdue</x-badge>@elseif($opened->wasCompletedLate())<x-badge tone="amber">completed late</x-badge>@endif
                        @if($opened->parent)<span class="pill">Subtask of <button type="button" class="linklike" wire:click="open({{ $opened->parent->id }})">{{ $opened->parent->title }}</button></span>@endif
                    </div>
                    <div class="task-view-progress"><div class="progress"><span style="width: {{ $pctOpen }}%"></span></div><small>{{ $pctOpen }}% done @if($opened->progress === null && $opened->status !== 'completed') (auto from time)@endif</small></div>
                </div>
                <div class="task-view-grid">
                    <div><span>Assignee</span><strong>{{ $opened->assignee?->name ?? '—' }}</strong></div>
                    <div><span>Assigned by</span><strong>{{ $opened->creator?->name ?? '—' }}</strong><small>{{ $opened->created_at?->format('d M Y, h:i A') }}</small></div>
                    <div><span>Project</span><strong>{{ $opened->project?->name ?? 'No project' }}</strong>@if($opened->project?->client_name)<small>{{ $opened->project->client_name }}</small>@endif</div>
                    <div><span>Due</span><strong>{{ $opened->due_on?->format('d M Y') ?? '—' }}</strong></div>
                    <div><span>Time logged</span><strong>@hms($loggedOpen)</strong><small>{{ $opened->estimated_hours !== null ? 'of '.(float) $opened->estimated_hours.' h estimated' : 'no estimate' }}</small></div>
                    <div><span>Completed</span><strong>{{ $opened->completed_at?->format('d M Y, h:i A') ?? '—' }}</strong></div>
                </div>
                @if($opened->description)<div class="task-view-section"><h3>Description</h3><p style="white-space:pre-line;margin:0">{{ $opened->description }}</p></div>@endif
                <div class="task-view-section">
                    <div class="task-view-section-head"><h3>Subtasks @if($opened->subtasks->isNotEmpty())<span class="muted">· {{ $opened->subtasks->where('status', 'completed')->count() }}/{{ $opened->subtasks->count() }} done</span>@endif</h3>
                        @if(! $opened->parent_id && (($canAssign && !$mine) || $canAddOwn))<button type="button" class="btn btn-sm" wire:click="create({{ $opened->id }})"><x-icon name="plus" class="icon-sm" />Add subtask</button>@endif</div>
                    <div class="list bordered">
                        @forelse($opened->subtasks as $sub)
                            <div class="list-row" wire:key="sub-{{ $sub->id }}"><div><button type="button" class="linklike" wire:click="open({{ $sub->id }})"><strong>{{ $sub->title }}</strong></button><small>{{ $sub->assignee?->name }}@if($sub->due_on) · due {{ $sub->due_on->format('d M') }}@endif</small></div><x-badge :status="$sub->status" /></div>
                        @empty
                            <p class="small muted" style="padding:10px 14px;margin:0">No subtasks yet.</p>
                        @endforelse
                    </div>
                </div>
                <div class="task-view-section">
                    <h3>History</h3>
                    <ol class="timeline">
                        @forelse($history as $event)
                            <li><strong>{{ str($event->action)->after('task.')->replace('_', ' ')->ucfirst() }}</strong> <span class="muted">by {{ $event->actor?->name ?? 'System' }}@if(isset($event->metadata['duration_seconds'])) · @hms($event->metadata['duration_seconds'])@endif @if(isset($event->metadata['to'])) · {{ $event->metadata['to'] }}%@endif</span><small>{{ $event->created_at?->format('d M Y, h:i A') }}</small></li>
                        @empty
                            <li class="muted">No history yet.</li>
                        @endforelse
                    </ol>
                </div>
                @if($opened->attachments->isNotEmpty())
                    <div class="task-view-section">
                        <h3>Documents <span class="muted">· {{ $opened->attachments->count() }}</span></h3>
                        @foreach($opened->attachments as $f)<div class="small" style="margin:4px 0"><a href="{{ route('work.task-file', $f) }}">📎 {{ $f->name }}</a> <span class="muted">· {{ $f->sizeLabel() }}@if($f->uploader) · {{ $f->uploader->name }}@endif · {{ $f->created_at->format('d M') }}</span></div>@endforeach
                    </div>
                @endif
                <div class="task-view-section">
                    @php($forClientOk = $clientReady && $opened->project?->client_id)
                    <h3>Comments @if($thread->isNotEmpty())<span class="muted">· {{ $thread->count() + $thread->sum(fn ($c) => $c->relationLoaded('replies') ? $c->replies->count() : 0) }}</span>@endif
                        @if($forClientOk)<span class="small" style="font-weight:normal;margin-left:8px">@if($opened->visible_to_client)<span style="color:var(--green)">● Client can see this task</span>@else<span class="muted">○ Hidden from client</span>@endif @if($canAssign && ! $mine)<button type="button" class="linklike" wire:click="toggleClient({{ $opened->id }})">{{ $opened->visible_to_client ? 'Hide' : 'Show to client' }}</button>@endif</span>@endif</h3>
                    @foreach($thread as $c)
                        <div wire:key="tc-{{ $c->id }}">
                            <div class="comment" @if($c->author?->client_id) style="background:#eef4ff" @endif><div><strong>{{ $c->author?->name ?? 'Former user' }}</strong>@if($c->author?->client_id) <x-badge tone="blue">Client</x-badge>@elseif($clientReady && $c->visible_to_client) <x-badge tone="green">Client can see</x-badge>@elseif($forClientOk) <x-badge tone="gray">Internal</x-badge>@endif <small class="muted">{{ $c->created_at->format('d M, h:i A') }}</small></div><div style="white-space:pre-line">{{ $c->body }}</div>
                                @if($clientReady && $replyToId !== $c->id)<button type="button" class="linklike small" wire:click="startReply({{ $c->id }})">Reply</button>@endif</div>
                            @if($clientReady)
                                <div style="margin-left:22px;border-left:2px solid var(--line);padding-left:10px">
                                    @foreach($c->replies as $r)
                                        <div class="comment" wire:key="tr-{{ $r->id }}" @if($r->author?->client_id) style="background:#eef4ff" @endif><div><strong>{{ $r->author?->name ?? 'Former user' }}</strong>@if($r->author?->client_id) <x-badge tone="blue">Client</x-badge>@endif <small class="muted">{{ $r->created_at->format('d M, h:i A') }}</small></div><div style="white-space:pre-line">{{ $r->body }}</div></div>
                                    @endforeach
                                    @if($replyToId === $c->id)
                                        <form wire:submit="addReply"><x-field label="Reply{{ $c->visible_to_client ? ' (the client will see it)' : ' (internal)' }}" name="replyBody"><textarea wire:model="replyBody" rows="2"></textarea></x-field>
                                            <div class="form-actions"><button type="button" class="btn btn-sm" wire:click="$set('replyToId', null)">Cancel</button><button class="btn btn-primary btn-sm" wire:loading.attr="disabled">Reply</button></div></form>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                    <form wire:submit="addComment" class="mt"><x-field label="Add a comment" name="comment"><textarea wire:model="comment" rows="2" placeholder="Question, update or blocker"></textarea></x-field>
                        @if($forClientOk)<label class="check small"><input type="checkbox" wire:model="commentForClient"> The client can see this comment (in the client portal)@unless($opened->visible_to_client) — the task itself is still hidden from the client @endunless</label>@endif
                        <div class="form-actions"><button class="btn btn-primary btn-sm" wire:loading.attr="disabled">Post</button></div></form>
                </div>
            </div>
            <div class="modal-foot">
                @if(($canAssign && !$mine) || ($canAddOwn && $opened->created_by === auth()->id()))<button type="button" class="btn" wire:click="edit({{ $opened->id }})">Edit</button>@endif
                <button type="button" class="btn" wire:click="closeModal">Close</button>
            </div>
        </x-modal>
    @endif

    @if($tsTask)
        <x-modal title="To timesheet · {{ $tsTask->title }}">
            <form wire:submit="saveToTimesheet"><div class="modal-body"><x-errors /><div class="form-grid">
                <x-field label="Project timesheet" name="tsProject"><input value="{{ $tsTask->project?->name }} · {{ $tsTask->assignee?->name }}" disabled></x-field>
                <x-field label="Date" name="tsDate" hint="the day this work goes on"><input type="date" wire:model="tsDate"></x-field>
                <x-field label="Time worked (minutes)" name="tsMinutes" hint="prefilled from the task timer, else the estimate"><input type="number" min="1" max="1440" wire:model="tsMinutes"></x-field>
            </div>
            @if($tsAlready)<p class="small" style="color:var(--amber)">This task already has {{ \App\Support\Duration::fromMinutes($tsAlready) }} on the timesheet (from its timer or an earlier add) — add only time that is not there yet.</p>@endif
            <p class="small muted">The line is hidden from the client until you show it on the Timesheets page.</p></div>
            <div class="modal-foot"><button type="button" class="btn" wire:click="$set('tsTaskId', null)">Cancel</button><button class="btn btn-primary" wire:loading.attr="disabled">Add to timesheet</button></div></form>
        </x-modal>
    @endif
</div>
