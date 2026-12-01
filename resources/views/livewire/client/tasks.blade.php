<div class="ctp">
    <style>
        .ctp{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--ink)}
        .ctp-wrap{display:grid;grid-template-columns:230px minmax(0,1fr);gap:18px;align-items:start}
        .ctp-side{background:#fff;border:1px solid var(--line);border-radius:14px;padding:14px;position:sticky;top:14px}
        .ctp-side h4{font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--faint);margin:2px 6px 8px}
        .ctp-proj{display:flex;align-items:center;gap:10px;width:100%;padding:8px;border:0;background:none;border-radius:10px;cursor:pointer;font:inherit;font-size:13.5px;font-weight:500;color:var(--ink-2);text-align:left}
        .ctp-proj:hover{background:var(--canvas)}.ctp-proj.on{background:var(--blue-soft);color:var(--navy);font-weight:650}
        .ctp-ic{width:28px;height:28px;border-radius:8px;display:grid;place-items:center;color:#fff;font-weight:700;font-size:13px;flex:none}
        .ctp-proj .nm{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .ctp-proj .cnt{font-size:11px;font-weight:700;color:var(--blue);background:var(--blue-soft);border-radius:6px;padding:1px 7px}
        .ctp-proj.on .cnt{background:#fff}
        .ctp-main{background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px 22px;min-width:0}
        .ctp-title{display:flex;align-items:center;gap:14px}
        .ctp-title .ctp-ic{width:44px;height:44px;border-radius:12px;font-size:20px}
        .ctp-title h1{font-size:24px;font-weight:700;letter-spacing:-.02em;color:var(--navy);margin:0;line-height:1.2}
        .ctp-title p{margin:3px 0 0;color:var(--muted);font-size:13px}
        .ctp-bar{display:flex;align-items:flex-end;gap:10px;border-bottom:1px solid var(--line);margin:16px 0;flex-wrap:wrap}
        .ctp-tab{display:inline-flex;align-items:center;gap:7px;padding:10px 2px;margin-right:18px;border:0;background:none;border-bottom:2px solid transparent;margin-bottom:-1px;font:inherit;font-size:14px;font-weight:600;color:var(--muted);cursor:pointer}
        .ctp-tab.on{color:var(--navy);border-bottom-color:var(--navy)}
        .ctp-tools{margin-left:auto;display:flex;gap:8px;align-items:center;padding-bottom:8px;position:relative}
        .ctp-search{display:flex;align-items:center;gap:7px;border:1px solid var(--line);border-radius:10px;padding:0 10px;height:36px;width:230px;background:#fff;color:var(--faint)}
        .ctp-search:focus-within{border-color:var(--blue)}
        .ctp-search input{border:0;outline:0;font:inherit;font-size:13.5px;width:100%;background:transparent;padding:0;color:var(--ink);box-shadow:none}
        .ctp-btn{display:inline-flex;align-items:center;gap:7px;height:36px;padding:0 12px;border:1px solid var(--line);border-radius:10px;background:#fff;font:inherit;font-size:13.5px;font-weight:600;color:var(--ink-2);cursor:pointer}
        .ctp-btn:hover{border-color:#c9d4e5}
        .ctp-btn .dot{background:var(--navy);color:#fff;border-radius:999px;font-size:11px;min-width:18px;height:18px;display:grid;place-items:center;padding:0 5px}
        .ctp-pop{position:absolute;right:0;top:44px;z-index:20;background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 12px 32px rgba(16,30,54,.12);padding:16px;width:300px}
        .ctp-pop h6{margin:0 0 12px;font-size:13px;font-weight:700;color:var(--ink)}
        .ctp-pop label{display:block;font-size:12px;font-weight:600;color:var(--muted);margin:0 0 12px}
        .ctp-pop select{display:block;width:100%;margin-top:5px;height:36px;border:1px solid var(--line);border-radius:9px;padding:0 9px;font:inherit;font-size:13.5px;font-weight:500;color:var(--ink);background:#fff}
        .ctp-pop .row{display:flex;justify-content:space-between;align-items:center;margin-top:4px}
        .ctp-chips{display:flex;gap:6px;flex-wrap:wrap;align-items:center;margin:-4px 0 14px}
        .ctp-chip{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;background:var(--blue-soft);color:var(--navy);border-radius:999px;padding:3px 6px 3px 10px}
        .ctp-chip button{border:0;background:none;cursor:pointer;color:var(--muted);font-size:15px;line-height:1;padding:0 3px}
        .ctp-board{display:grid;grid-template-columns:repeat(4,minmax(240px,1fr));gap:14px;overflow-x:auto;align-items:start;padding-bottom:4px}
        .ctp-col{background:var(--canvas);border-radius:14px;padding:10px}
        .ctp-colh{display:flex;align-items:center;gap:8px;background:#fff;border:1px solid var(--line);border-radius:10px;padding:9px 12px;margin-bottom:10px;font-size:14px;font-weight:650;color:var(--ink)}
        .ctp-ring{width:13px;height:13px;border-radius:50%;border:2.5px solid currentColor;flex:none;display:inline-block}
        .ctp-num{font-size:11px;font-weight:700;border-radius:6px;padding:1px 7px;background:var(--blue-soft);color:var(--blue)}
        .ctp-card{display:block;width:100%;text-align:left;background:#fff;border:1px solid var(--line);border-radius:12px;padding:13px 14px;margin-bottom:10px;cursor:pointer;font:inherit;color:inherit;transition:border-color .15s,box-shadow .15s}
        .ctp-card:hover{border-color:#c9d4e5;box-shadow:0 4px 14px rgba(16,30,54,.07)}
        .ctp-tags{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:9px}
        .ctp-tag{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;border-radius:6px;padding:2px 8px;line-height:1.5;white-space:nowrap}
        .ctp-tag.proj{background:var(--violet-soft);color:var(--violet)}
        .ctp-tag.p-low{background:var(--line-2);color:var(--ink-2)}.ctp-tag.p-normal{background:var(--blue-soft);color:var(--blue)}
        .ctp-tag.p-high{background:var(--amber-soft);color:var(--amber)}.ctp-tag.p-urgent{background:var(--red-soft);color:var(--red)}
        .ctp-tag i{width:6px;height:6px;border-radius:50%;background:currentColor;display:inline-block}
        .ctp-card h5{font-size:14.5px;font-weight:650;color:var(--ink);margin:0 0 4px;line-height:1.35}
        .ctp-card .desc{font-size:12.5px;color:var(--muted);margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .ctp-bar2{height:5px;background:var(--line-2);border-radius:99px;margin-top:10px;overflow:hidden}.ctp-bar2 span{display:block;height:100%;background:var(--blue);border-radius:99px}
        .ctp-foot{display:flex;align-items:center;justify-content:space-between;gap:8px;border-top:1px solid var(--line-2);margin-top:11px;padding-top:10px;font-size:12px;font-weight:500;color:var(--muted)}
        .ctp-av{width:26px;height:26px;border-radius:50%;background:var(--blue-soft);color:var(--blue);font-size:10.5px;font-weight:700;display:grid;place-items:center}
        .ctp-meta{display:flex;align-items:center;gap:10px;white-space:nowrap}.ctp-meta span{display:inline-flex;align-items:center;gap:3px}
        .ctp-late{color:var(--red);font-weight:600}
        .ctp-more{display:block;width:100%;border:1px dashed #c9d4e5;background:none;border-radius:10px;padding:8px;font:inherit;font-size:12.5px;font-weight:600;color:var(--blue);cursor:pointer}
        .ctp-empty{font-size:12.5px;color:var(--faint);text-align:center;padding:16px 6px}
        .ctp-table th{font-size:12px;font-weight:650;color:var(--muted)}
        .ctp-table td{font-size:13.5px;vertical-align:middle}
        .ct-thread .comment.client{background:#eef4ff}
        .ct-thread .replies{margin-left:22px;border-left:2px solid var(--line);padding-left:10px}
        .ct-who{font-size:11px;padding:1px 6px;border-radius:6px;background:var(--navy);color:#fff;margin-left:4px}
        [x-cloak]{display:none!important}
        @media (max-width:900px){.ctp-wrap{grid-template-columns:1fr}.ctp-side{position:static}.ctp-board{grid-template-columns:repeat(4,78vw)}.ctp-search{width:160px}}
    </style>
    @php($palette = ['#3461d1', '#6b4bd1', '#12804a', '#c2410c', '#0e7490', '#be185d'])
    @php($iconColor = fn ($id) => $palette[$id % count($palette)])
    @php($current = $project ? $projects->firstWhere('id', $project) : null)
    @php($showDev = fn ($t) => (bool) $t->project?->client_sees_developer)
    @php($initials = fn ($name) => collect(preg_split('/\s+/', trim((string) $name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join(''))
    @php($prioLabels = ['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])
    @php($colColor = ['todo' => 'var(--faint)', 'in_progress' => 'var(--blue)', 'on_hold' => 'var(--amber)', 'completed' => 'var(--green)'])
    @php($dueLabels = ['overdue' => 'Overdue', 'week' => 'Due in the next 7 days', 'none' => 'No due date'])
    @php($sortLabels = ['due' => 'Due date (soonest first)', 'newest' => 'Newest first', 'priority' => 'Priority (urgent first)'])

    <div class="ctp-wrap">
        <aside class="ctp-side">
            <h4>Your projects</h4>
            <button type="button" @class(['ctp-proj', 'on' => ! $project]) wire:click="$set('project', null)"><span class="ctp-ic" style="background:var(--navy)">★</span><span class="nm">All projects</span>@if($openByProject->sum())<span class="cnt">{{ $openByProject->sum() }}</span>@endif</button>
            @foreach($projects as $p)
                <button type="button" wire:key="pj-{{ $p->id }}" @class(['ctp-proj', 'on' => $project === $p->id]) wire:click="$set('project', {{ $p->id }})"><span class="ctp-ic" style="background:{{ $iconColor($p->id) }}">{{ mb_strtoupper(mb_substr($p->name, 0, 1)) }}</span><span class="nm" title="{{ $p->name }}">{{ $p->name }}</span>@if($openByProject[$p->id] ?? 0)<span class="cnt">{{ $openByProject[$p->id] }}</span>@endif</button>
            @endforeach
            <p class="small muted" style="margin:12px 6px 0">The number shows open tasks.</p>
        </aside>

        <section class="ctp-main">
            <div class="ctp-title">
                <span class="ctp-ic" style="background:{{ $current ? $iconColor($current->id) : 'var(--navy)' }}">{{ $current ? mb_strtoupper(mb_substr($current->name, 0, 1)) : '★' }}</span>
                <div><h1>{{ $current?->name ?? 'All projects' }}</h1><p>{{ $counts['total'] }} tasks · {{ $counts['in_progress'] }} in progress · {{ $counts['completed'] }} completed @if($counts['overdue'])· <span class="ctp-late">{{ $counts['overdue'] }} overdue</span>@endif</p></div>
            </div>

            <div class="ctp-bar">
                <button type="button" @class(['ctp-tab', 'on' => $view === 'board']) wire:click="$set('view', 'board')"><x-icon name="layers" class="icon-sm" />Kanban</button>
                <button type="button" @class(['ctp-tab', 'on' => $view === 'list']) wire:click="$set('view', 'list')"><x-icon name="list" class="icon-sm" />Table</button>
                <div class="ctp-tools" x-data="{ open: false }" x-on:keydown.escape.window="open = false">
                    <label class="ctp-search"><x-icon name="search" class="icon-sm" /><input type="search" wire:model.live.debounce.400ms="search" placeholder="Search tasks" aria-label="Search tasks"></label>
                    <button type="button" class="ctp-btn" x-on:click="open = ! open" :aria-expanded="open"><x-icon name="filter" class="icon-sm" />Filter @if($activeFilters)<span class="dot">{{ $activeFilters }}</span>@endif</button>
                    <div class="ctp-pop" x-show="open" x-cloak x-on:click.outside="open = false" x-transition.opacity>
                        <h6>Filter tasks</h6>
                        <label>Status<select wire:model.live="status"><option value="">All statuses</option><option value="open">Open (not completed)</option>@foreach($labels as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></label>
                        <label>Priority<select wire:model.live="priority"><option value="">All priorities</option>@foreach($prioLabels as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></label>
                        <label>Due date<select wire:model.live="due"><option value="">Any time</option>@foreach($dueLabels as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></label>
                        <label>Sort by<select wire:model.live="sort">@foreach($sortLabels as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></label>
                        <div class="row"><button type="button" class="btn btn-sm btn-ghost" wire:click="clearFilters">Clear all</button><button type="button" class="btn btn-sm btn-primary" x-on:click="open = false">Done</button></div>
                    </div>
                </div>
            </div>

            @if($activeFilters || trim($search) !== '')
                <div class="ctp-chips">
                    @if(trim($search) !== '')<span class="ctp-chip">Search: “{{ \Illuminate\Support\Str::limit($search, 24) }}”<button type="button" wire:click="$set('search', '')" aria-label="Remove search">×</button></span>@endif
                    @if($status !== '')<span class="ctp-chip">Status: {{ $status === 'open' ? 'Open' : ($labels[$status] ?? $status) }}<button type="button" wire:click="$set('status', '')" aria-label="Remove status filter">×</button></span>@endif
                    @if($priority !== '')<span class="ctp-chip">Priority: {{ $prioLabels[$priority] ?? $priority }}<button type="button" wire:click="$set('priority', '')" aria-label="Remove priority filter">×</button></span>@endif
                    @if($due !== '')<span class="ctp-chip">{{ $dueLabels[$due] ?? $due }}<button type="button" wire:click="$set('due', '')" aria-label="Remove due filter">×</button></span>@endif
                    @if($sort !== 'due')<span class="ctp-chip">Sort: {{ $sortLabels[$sort] ?? $sort }}<button type="button" wire:click="$set('sort', 'due')" aria-label="Reset sort">×</button></span>@endif
                    <button type="button" class="linklike small" wire:click="clearFilters">Clear all</button>
                </div>
            @endif

            @if(! $counts['total'])
                <x-empty title="No tasks shared yet" icon="check">Tasks appear here once the team shares them with you.</x-empty>
            @elseif($view === 'board')
                <div class="ctp-board">
                    @foreach($labels as $key => $label)
                        @php($col = $tasks->where('status', $key))
                        @php($col = $key === 'completed' ? $col->sortByDesc(fn ($t) => $t->completed_at?->timestamp ?? 0) : $col)
                        @php($shown = $key === 'completed' && ! $allDone ? $col->take(12) : $col)
                        <div class="ctp-col">
                            <div class="ctp-colh"><span class="ctp-ring" style="color:{{ $colColor[$key] }}"></span>{{ $label }}<span class="ctp-num">{{ $col->count() }}</span></div>
                            @forelse($shown as $t)
                                @php($pct = $t->progressPercent())
                                <button type="button" class="ctp-card" wire:key="b-{{ $t->id }}" wire:click="open({{ $t->id }})">
                                    <div class="ctp-tags">
                                        @if(! $project)<span class="ctp-tag proj">{{ \Illuminate\Support\Str::limit($t->project?->name, 22) }}</span>@endif
                                        <span class="ctp-tag p-{{ $t->priority }}"><i></i>{{ $prioLabels[$t->priority] ?? ucfirst((string) $t->priority) }}</span>
                                    </div>
                                    <h5>{{ $t->title }}</h5>
                                    @if($t->parent)<p class="desc">Part of {{ $t->parent->title }}</p>@elseif($t->description)<p class="desc">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $t->description), 80) }}</p>@endif
                                    @if(in_array($key, ['in_progress', 'on_hold'], true) && $pct > 0)<div class="ctp-bar2" title="{{ $pct }}% done"><span style="width: {{ $pct }}%"></span></div>@endif
                                    <div class="ctp-foot">
                                        <span style="display:inline-flex;align-items:center;gap:8px">
                                            @if($showDev($t) && $t->assignee)<span class="ctp-av" title="{{ $t->assignee->name }}">{{ $initials($t->assignee->name) }}</span>@endif
                                            @if($key === 'completed' && $t->completed_at)<span>Done {{ $t->completed_at->format('d M') }}</span>@elseif($t->due_on)<span @class(['ctp-late' => $t->isOverdue()])>Due {{ $t->due_on->format('d M') }}</span>@else<span>No due date</span>@endif
                                        </span>
                                        <span class="ctp-meta">
                                            <span title="Documents"><x-icon name="file" class="icon-sm" />{{ $t->attachments_count }}</span>
                                            <span title="Comments"><x-icon name="message" class="icon-sm" />{{ $t->comments_count }}</span>
                                        </span>
                                    </div>
                                </button>
                            @empty
                                <div class="ctp-empty">No tasks here</div>
                            @endforelse
                            @if($key === 'completed' && $col->count() > 12)<button type="button" class="ctp-more" wire:click="$toggle('allDone')">{{ $allDone ? 'Show fewer' : 'Show all '.$col->count().' completed' }}</button>@endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="table-wrap"><table class="table ctp-table">
                    <thead><tr><th>Task</th>@unless($project)<th>Project</th>@endunless<th>Status</th><th>Priority</th><th>Progress</th><th>Due</th><th class="num">Docs</th><th class="num">Comments</th></tr></thead>
                    <tbody>
                    @forelse($tasks as $t)
                        @php($pct = $t->progressPercent())
                        <tr wire:key="l-{{ $t->id }}">
                            <td><button type="button" class="linklike" wire:click="open({{ $t->id }})"><strong>@if($t->parent)<span class="muted">{{ \Illuminate\Support\Str::limit($t->parent->title, 25) }} › </span>@endif{{ $t->title }}</strong></button>@if($showDev($t) && $t->assignee)<small>{{ $t->assignee->name }}</small>@endif</td>
                            @unless($project)<td>{{ $t->project?->name }}</td>@endunless
                            <td class="nowrap"><span class="ctp-ring" style="color:{{ $colColor[$t->status] ?? 'var(--faint)' }};width:10px;height:10px;border-width:2px;margin-right:6px"></span>{{ $labels[$t->status] ?? $t->status }}</td>
                            <td><span class="ctp-tag p-{{ $t->priority }}"><i></i>{{ $prioLabels[$t->priority] ?? $t->priority }}</span></td>
                            <td style="min-width:110px"><div class="ctp-bar2" style="margin-top:0"><span style="width: {{ $pct }}%"></span></div><small class="muted">{{ $pct }}%</small></td>
                            <td class="nowrap">{{ $t->due_on?->format('d M Y') ?? '—' }}@if($t->isOverdue())<small class="ctp-late" style="display:block">{{ $t->due_on->diffInDays(today()) }} days overdue</small>@endif</td>
                            <td class="num">{{ $t->attachments_count ?: '—' }}</td>
                            <td class="num">{{ $t->comments_count ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><x-empty title="No task matches these filters" icon="search" /></td></tr>
                    @endforelse
                    </tbody>
                </table></div>
            @endif
        </section>
    </div>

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
