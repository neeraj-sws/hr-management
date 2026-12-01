<div>
    <style>
        .ct-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;margin-bottom:14px}
        .ct-card{background:#fff;border:1px solid var(--line);border-radius:12px;padding:10px 14px;text-align:left;cursor:pointer}
        .ct-card span{display:block;font-size:12px;color:var(--muted)}.ct-card strong{font-size:22px}
        .ct-card.on{border-color:#1f3a5f;box-shadow:0 0 0 2px rgba(31,58,95,.15)}
        .ct-toolbar{display:flex;gap:10px;flex-wrap:wrap;align-items:end;margin-bottom:14px}
        .ct-toolbar .field{margin:0}
        .ct-views{display:inline-flex;border:1px solid var(--line);border-radius:10px;overflow:hidden}
        .ct-views button{border:0;background:#fff;padding:7px 14px;cursor:pointer;font-weight:600}.ct-views button.on{background:#1f3a5f;color:#fff}
        .ct-board{display:grid;grid-template-columns:repeat(4,minmax(230px,1fr));gap:12px;overflow-x:auto;align-items:start}
        .ct-col{background:var(--canvas);border-radius:12px;padding:10px;min-height:120px}
        .ct-col h3{font-size:13px;margin:2px 4px 10px;display:flex;justify-content:space-between;text-transform:uppercase;letter-spacing:.03em}
        .ct-col.todo h3{color:#2563eb}.ct-col.in_progress h3{color:#16a34a}.ct-col.on_hold h3{color:#d97706}.ct-col.completed h3{color:#64748b}
        .ct-task{background:#fff;border:1px solid var(--line);border-radius:10px;padding:10px 12px;margin-bottom:8px;cursor:pointer;width:100%;text-align:left;font:inherit}
        .ct-task:hover{border-color:#1f3a5f}
        .ct-task strong{display:block;font-size:14px;margin-bottom:4px}
        .ct-task small{display:block;color:var(--muted);font-size:12px}
        .ct-meta{display:flex;justify-content:space-between;gap:6px;margin-top:6px;font-size:12px;color:var(--muted)}
        .ct-late{color:var(--red);font-weight:600}
        .ct-thread .comment.client{background:#eef4ff}
        .ct-thread .replies{margin-left:22px;border-left:2px solid var(--line);padding-left:10px}
        .ct-who{font-size:11px;padding:1px 6px;border-radius:6px;background:#1f3a5f;color:#fff;margin-left:4px}
        @media (max-width:800px){.ct-board{grid-template-columns:repeat(4,80vw)}}
    </style>

    <div class="page-head"><div><h1>Tasks</h1><p>All tasks of your projects in one place. Open a task to see its progress and to talk to the team.</p></div></div>

    @php($cards = [['All', $counts['total'], "\$set('status', ''); \$set('due', '')", $status === '' && $due === ''], ['To do', $counts['todo'], "\$set('status', 'todo'); \$set('due', '')", $status === 'todo'], ['In progress', $counts['in_progress'], "\$set('status', 'in_progress'); \$set('due', '')", $status === 'in_progress'], ['On hold', $counts['on_hold'], "\$set('status', 'on_hold'); \$set('due', '')", $status === 'on_hold'], ['Overdue', $counts['overdue'], "\$set('status', ''); \$set('due', 'overdue')", $due === 'overdue'], ['Completed', $counts['completed'], "\$set('status', 'completed'); \$set('due', '')", $status === 'completed']])
    <div class="ct-cards">
        @foreach($cards as [$label, $n, $click, $on])
            <button type="button" @class(['ct-card', 'on' => $on]) wire:click="{{ $click }}"><span>{{ $label }}</span><strong @if($label === 'Overdue' && $n) style="color:var(--red)" @endif>{{ $n }}</strong></button>
        @endforeach
    </div>

    <div class="ct-toolbar">
        <label class="field"><span>Search</span><input type="search" wire:model.live.debounce.400ms="search" placeholder="Task title"></label>
        @if($projects->count() > 1)<label class="field"><span>Project</span><select wire:model.live="project"><option value="">All projects</option>@foreach($projects as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></label>@endif
        <label class="field"><span>Status</span><select wire:model.live="status"><option value="">All</option><option value="open">Open (not completed)</option>@foreach($labels as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></label>
        <label class="field"><span>Due</span><select wire:model.live="due"><option value="">Any time</option><option value="overdue">Overdue</option><option value="week">Due in the next 7 days</option></select></label>
        <div style="margin-left:auto" class="ct-views"><button type="button" @class(['on' => $view === 'board']) wire:click="$set('view', 'board')">Board</button><button type="button" @class(['on' => $view === 'list']) wire:click="$set('view', 'list')">List</button></div>
    </div>

    @php($showDev = fn ($t) => (bool) $t->project?->client_sees_developer)
    @if($tasks->isEmpty())
        <section class="card"><x-empty title="No tasks to show" icon="check">@if($counts['total'])No task matches these filters.@else Tasks appear here once the team shares them with you.@endif</x-empty></section>
    @elseif($view === 'board')
        <div class="ct-board">
            @foreach($labels as $key => $label)
                @php($col = $tasks->where('status', $key))
                <div class="ct-col {{ $key }}">
                    <h3><span>{{ $label }}</span><span>{{ $col->count() }}</span></h3>
                    @foreach($col as $t)
                        @php($pct = $t->progressPercent())
                        <button type="button" class="ct-task" wire:key="b-{{ $t->id }}" wire:click="open({{ $t->id }})">
                            <strong>{{ $t->title }}</strong>
                            <small>{{ $t->project?->name }}@if($t->parent) · in {{ \Illuminate\Support\Str::limit($t->parent->title, 30) }}@endif</small>
                            @if($key !== 'completed')<div class="progress" style="margin-top:6px"><span style="width: {{ $pct }}%"></span></div>@endif
                            <div class="ct-meta">
                                <span>@if($t->due_on)<span @class(['ct-late' => $t->isOverdue()])>Due {{ $t->due_on->format('d M') }}</span>@elseif($t->completed_at)Done {{ $t->completed_at->format('d M') }}@else No due date @endif</span>
                                <span>@if($t->comments_count)💬 {{ $t->comments_count }} @endif @if($showDev($t) && $t->assignee){{ \Illuminate\Support\Str::before($t->assignee->name, ' ') }}@endif</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endforeach
        </div>
    @else
        <section class="card"><div class="table-wrap"><table class="table">
            <thead><tr><th>Task</th><th>Project</th><th>Status</th><th>Progress</th><th>Due</th><th>Comments</th></tr></thead>
            <tbody>
            @foreach($tasks as $t)
                @php($pct = $t->progressPercent())
                <tr wire:key="l-{{ $t->id }}">
                    <td><button type="button" class="linklike" wire:click="open({{ $t->id }})"><strong>@if($t->parent)<span class="muted">{{ \Illuminate\Support\Str::limit($t->parent->title, 25) }} › </span>@endif{{ $t->title }}</strong></button>@if($showDev($t) && $t->assignee)<small>{{ $t->assignee->name }}</small>@endif</td>
                    <td>{{ $t->project?->name }}</td>
                    <td><x-badge :status="$t->status">{{ $labels[$t->status] ?? $t->status }}</x-badge></td>
                    <td style="min-width:110px"><div class="progress"><span style="width: {{ $pct }}%"></span></div><small>{{ $pct }}%</small></td>
                    <td class="nowrap">{{ $t->due_on?->format('d M Y') ?? '—' }}@if($t->isOverdue())<small class="ct-late">{{ $t->due_on->diffInDays(today()) }} days overdue</small>@endif</td>
                    <td>{{ $t->comments_count ?: '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table></div></section>
    @endif

    @if($opened)
        @php($pctOpen = $opened->progressPercent($work->loggedSeconds($opened)))
        <x-modal :title="$opened->title" size="lg" close="close">
            <div class="modal-body task-view">
                <div class="task-view-head">
                    <div class="pill-row">
                        <x-badge :status="$opened->status">{{ $labels[$opened->status] ?? $opened->status }}</x-badge>
                        @if($opened->isOverdue())<x-badge tone="red">{{ $opened->due_on->diffInDays(today()) }} days overdue</x-badge>@endif
                        @if($opened->parent)<span class="pill">Part of {{ $opened->parent->title }}</span>@endif
                    </div>
                    <div class="task-view-progress"><div class="progress"><span style="width: {{ $pctOpen }}%"></span></div><small>{{ $pctOpen }}% done</small></div>
                </div>
                <div class="task-view-grid">
                    <div><span>Project</span><strong>{{ $opened->project?->name }}</strong></div>
                    @if($showDev($opened))<div><span>Working on it</span><strong>{{ $opened->assignee?->name ?? '—' }}</strong></div>@endif
                    <div><span>Due</span><strong>{{ $opened->due_on?->format('d M Y') ?? '—' }}</strong></div>
                    <div><span>Created</span><strong>{{ $opened->created_at?->format('d M Y') }}</strong></div>
                    <div><span>Completed</span><strong>{{ $opened->completed_at?->format('d M Y, h:i A') ?? '—' }}</strong></div>
                </div>
                @if($opened->description)<div class="task-view-section"><h3>Description</h3><p style="white-space:pre-line;margin:0">{{ $opened->description }}</p></div>@endif
                @if($openedSubtasks->isNotEmpty())
                    <div class="task-view-section"><h3>Subtasks <span class="muted">· {{ $openedSubtasks->where('status', 'completed')->count() }}/{{ $openedSubtasks->count() }} done</span></h3>
                        <div class="list bordered">@foreach($openedSubtasks as $sub)<div class="list-row" wire:key="s-{{ $sub->id }}"><button type="button" class="linklike" wire:click="open({{ $sub->id }})"><strong>{{ $sub->title }}</strong></button><x-badge :status="$sub->status">{{ $labels[$sub->status] ?? $sub->status }}</x-badge></div>@endforeach</div>
                    </div>
                @endif
                @if($opened->attachments->isNotEmpty())
                    <div class="task-view-section"><h3>Documents <span class="muted">· {{ $opened->attachments->count() }}</span></h3>
                        @foreach($opened->attachments as $f)<div class="small" style="margin:4px 0"><a href="{{ route('client.task-file', $f) }}">📎 {{ $f->name }}</a> <span class="muted">· {{ $f->sizeLabel() }} · {{ $f->created_at->format('d M') }}</span></div>@endforeach
                    </div>
                @endif

                <div class="task-view-section ct-thread">
                    <h3>Discussion @if($thread->isNotEmpty())<span class="muted">· {{ $thread->count() + $thread->sum(fn ($c) => $c->replies->count()) }}</span>@endif</h3>
                    @forelse($thread as $c)
                        <div wire:key="c-{{ $c->id }}">
                            <div @class(['comment', 'client' => $c->byClient()])>
                                <div><strong>{{ $c->author?->name ?? 'Former user' }}</strong>@if($c->byClient())<span class="ct-who">You / your team</span>@else<span class="ct-who" style="background:#16a34a">Team</span>@endif <small class="muted">{{ $c->created_at->format('d M, h:i A') }}</small></div>
                                <div style="white-space:pre-line">{{ $c->body }}</div>
                                @if($replyTo !== $c->id)<button type="button" class="linklike small" wire:click="startReply({{ $c->id }})">Reply</button>@endif
                            </div>
                            <div class="replies">
                                @foreach($c->replies as $r)
                                    <div @class(['comment', 'client' => $r->byClient()]) wire:key="r-{{ $r->id }}"><div><strong>{{ $r->author?->name ?? 'Former user' }}</strong>@if($r->byClient())<span class="ct-who">You / your team</span>@else<span class="ct-who" style="background:#16a34a">Team</span>@endif <small class="muted">{{ $r->created_at->format('d M, h:i A') }}</small></div><div style="white-space:pre-line">{{ $r->body }}</div></div>
                                @endforeach
                                @if($replyTo === $c->id)
                                    <form wire:submit="addReply"><x-field label="Your reply" name="reply"><textarea wire:model="reply" rows="2" autofocus></textarea></x-field>
                                        <div class="form-actions"><button type="button" class="btn btn-sm" wire:click="$set('replyTo', null)">Cancel</button><button class="btn btn-primary btn-sm" wire:loading.attr="disabled">Reply</button></div></form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="small muted">No comments yet. Ask a question or share feedback below — the team is told right away.</p>
                    @endforelse
                    <form wire:submit="addComment" class="mt"><x-field label="Add a comment" name="comment"><textarea wire:model="comment" rows="3" placeholder="Question, feedback or a change you need"></textarea></x-field><div class="form-actions"><button class="btn btn-primary btn-sm" wire:loading.attr="disabled">Post comment</button></div></form>
                </div>

                <div class="task-view-section">
                    <h3>History</h3>
                    <ol class="timeline">
                        @forelse($history as $event)
                            @php($what = ['task.created' => 'Task created', 'task.started' => 'Work started', 'task.completed' => 'Completed', 'task.reopened' => 'Reopened', 'task.progress_updated' => 'Progress updated', 'task.due_changed' => 'Due date changed', 'task.status_changed' => 'Status changed', 'task.shown_to_client' => 'Shared with you'][$event->action] ?? 'Updated')
                            @php($to = $event->metadata['to'] ?? null)
                            <li><strong>{{ $what }}</strong>@if($event->action === 'task.progress_updated' && $to !== null) <span class="muted">· {{ $to }}%</span>@elseif($event->action === 'task.due_changed') <span class="muted">· {{ $to ? \Illuminate\Support\Carbon::parse($to)->format('d M Y') : 'removed' }}</span>@elseif($event->action === 'task.status_changed' && is_string($to)) <span class="muted">· {{ $labels[$to] ?? $to }}</span>@endif<small>{{ $event->created_at?->format('d M Y, h:i A') }}</small></li>
                        @empty
                            <li class="muted">No history yet.</li>
                        @endforelse
                    </ol>
                </div>
            </div>
            <div class="modal-foot"><button type="button" class="btn" wire:click="close">Close</button></div>
        </x-modal>
    @endif
</div>
