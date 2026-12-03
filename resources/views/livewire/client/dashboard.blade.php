<div class="cdb">
    <style>
        .cdb{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--ink)}
        .cdb-top{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:18px}
        .cdb-hello{display:flex;align-items:center;gap:16px}
        .cdb-av{width:60px;height:60px;border-radius:50%;display:grid;place-items:center;background:var(--blue-soft);color:var(--blue);font-weight:800;font-size:22px;flex:none}
        .cdb-hello h1{margin:0;font-size:26px;font-weight:800;letter-spacing:-.02em;color:var(--navy);line-height:1.2}
        .cdb-hello p{margin:3px 0 0;color:var(--muted);font-size:13.5px}
        .cdb-tools{display:flex;flex-direction:row;gap:10px;align-items:center;flex-wrap:wrap}
        .cdb-sel{-webkit-appearance:none;-moz-appearance:none;appearance:none;background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23475467' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 12px center;padding-right:36px !important;cursor:pointer;width:auto;min-width:130px;max-width:220px;height:40px;border:1px solid var(--line);border-radius:10px;padding:0 12px;font:inherit;font-size:13.5px;font-weight:600;color:var(--ink-2)}
        .cdb-today{display:flex;align-items:center;gap:10px;background:#fff;border:1px solid var(--line);border-radius:10px;padding:5px 14px;line-height:1.25}
        .cdb-today small{display:block;color:var(--muted);font-size:11.5px}.cdb-today strong{font-size:13.5px;font-weight:700}
        .cdb-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:16px}
        .cdb-stat{display:flex;align-items:center;gap:14px;background:#fff;border:1px solid var(--line);border-radius:14px;padding:16px 18px;text-decoration:none;color:inherit;transition:box-shadow .15s,border-color .15s}
        .cdb-stat:hover{border-color:#c9d4e5;box-shadow:0 6px 18px rgba(16,30,54,.07)}
        .cdb-ico{width:52px;height:52px;border-radius:14px;display:grid;place-items:center;flex:none}
        .cdb-ico svg{width:26px;height:26px}
        .cdb-stat strong{display:block;font-size:28px;font-weight:800;line-height:1.1}
        .cdb-stat span{font-size:13.5px;font-weight:600;color:var(--ink-2)}
        .cdb-stat small{display:block;font-size:11.5px;color:var(--muted)}
        .cdb-todo{background:#fff;border:1px solid var(--line);border-radius:14px;padding:16px 20px;margin-bottom:16px}
        .cdb-todo h2{margin:0 0 12px;font-size:17px;font-weight:800;color:var(--navy);display:flex;align-items:center;gap:8px}
        .cdb-todo-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:10px}
        .cdb-ti{display:flex;align-items:center;gap:12px;border:1px solid var(--line);border-radius:12px;padding:11px 14px;text-decoration:none;color:inherit;transition:border-color .15s,box-shadow .15s}
        .cdb-ti:hover{border-color:#c0cde6;box-shadow:0 4px 14px rgba(16,30,54,.06)}
        .cdb-ti .ti{width:38px;height:38px;border-radius:10px;display:grid;place-items:center;flex:none}.cdb-ti .ti svg{width:20px;height:20px}
        .cdb-ti strong{display:block;font-size:13.5px;font-weight:800;color:var(--ink);line-height:1.3}.cdb-ti small{display:block;font-size:12.5px;color:var(--muted);margin-top:1px}
        .cdb-ti .go{margin-left:auto;color:var(--faint);flex:none}.cdb-ti .go svg{width:16px;height:16px}
        .cdb-clear{display:flex;align-items:center;gap:10px;font-size:14px;font-weight:600;color:var(--green)}.cdb-clear svg{width:20px;height:20px}
        .cdb-cols{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:16px;align-items:start;margin-bottom:22px}
        .cdb-card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px 20px;margin-bottom:16px}
        .cdb-cols .cdb-card:last-child{margin-bottom:0}
        .cdb-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px}
        .cdb-head h2{margin:0;font-size:17px;font-weight:800;color:var(--navy)}
        .cdb-head h2 small{font-weight:500;color:var(--muted);font-size:13.5px;margin-left:4px}
        .cdb-link{font-size:13px;font-weight:700;color:var(--blue);text-decoration:none}
        .cdb-over{display:grid;grid-template-columns:150px minmax(0,1fr) minmax(0,.8fr);gap:22px;align-items:center}
        .cdb-donut{position:relative;width:150px;height:150px}
        .cdb-donut svg{width:150px;height:150px;transform:rotate(-90deg)}
        .cdb-donut div{position:absolute;inset:0;display:grid;place-content:center;text-align:center}
        .cdb-donut strong{font-size:26px;font-weight:800;line-height:1.1}.cdb-donut span{font-size:12.5px;color:var(--muted)}
        .cdb-leg div{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:7px 0;border-bottom:1px solid var(--line-2);font-size:13.5px}
        .cdb-leg div:last-child{border-bottom:0}.cdb-leg span{display:flex;align-items:center;gap:8px;color:var(--ink-2)}.cdb-leg i{width:10px;height:10px;border-radius:50%;display:inline-block}
        .cdb-leg b{font-weight:700}
        .cdb-total{border-left:1px solid var(--line-2);padding-left:22px}
        .cdb-total small{color:var(--muted);font-size:13px}.cdb-total strong{display:block;font-size:30px;font-weight:800;margin:2px 0 8px}
        .cdb-pill{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;border-radius:999px;padding:5px 12px}
        .cdb-sum{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
        .cdb-sum div{display:flex;align-items:center;gap:11px;padding-right:8px}
        .cdb-sum .ci{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;flex:none}.cdb-sum .ci svg{width:20px;height:20px}
        .cdb-sum strong{display:block;font-size:15.5px;font-weight:800;line-height:1.2}.cdb-sum small{font-size:11.5px;color:var(--muted)}
        .cdb-act{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--line-2)}
        .cdb-act:last-child{border-bottom:0}
        .cdb-act .ai{width:32px;height:32px;border-radius:50%;display:grid;place-items:center;flex:none}.cdb-act .ai svg{width:17px;height:17px}
        .cdb-act a{font-size:13.5px;font-weight:600;color:var(--blue);text-decoration:none;display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .cdb-act small{display:block;color:var(--muted);font-size:12px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .cdb-act time{font-size:12px;color:var(--muted);white-space:nowrap;margin-left:auto;padding-left:10px}
        .cdb-sec{display:flex;align-items:center;justify-content:space-between;margin:0 0 12px}
        .cdb-sec h2{margin:0;font-size:20px;font-weight:800;color:var(--navy);display:flex;align-items:center;gap:10px}
        .cdb-proj{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
        .cdb-pc{background:#fff;border:1px solid var(--line);border-left-width:5px;border-radius:14px;padding:16px 18px}
        .cdb-pc header{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:12px}
        .cdb-pc h3{margin:0;font-size:16.5px;font-weight:800;color:var(--ink);line-height:1.25}
        .cdb-act-tag{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:600;color:var(--green);background:var(--green-soft);border-radius:999px;padding:1px 9px;margin-top:5px}
        .cdb-act-tag i{width:6px;height:6px;border-radius:50%;background:var(--green)}
        .cdb-open{display:inline-flex;align-items:center;gap:6px;white-space:nowrap;font-size:12.5px;font-weight:700;color:#fff;background:var(--blue);border-radius:8px;padding:6px 12px;text-decoration:none}
        .cdb-row{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px 0;border-top:1px solid var(--line-2);font-size:13.5px}
        .cdb-row span{display:flex;align-items:center;gap:8px;color:var(--ink-2)}
        .cdb-row strong{font-weight:700;display:flex;align-items:center;gap:8px;text-align:right;flex-wrap:wrap;justify-content:flex-end}
        .cdb-ok{font-size:12px;font-weight:700;color:var(--green);background:var(--green-soft);border-radius:6px;padding:2px 9px}
        .cdb-wait{font-size:12px;font-weight:700;color:var(--amber);background:var(--amber-soft);border-radius:6px;padding:2px 9px;text-decoration:none}
        .cdb-warn{font-size:12px;font-weight:700;color:var(--red);background:var(--red-soft);border-radius:6px;padding:2px 9px}
        @media (max-width:1100px){.cdb-cols{grid-template-columns:1fr}.cdb-proj{grid-template-columns:repeat(2,minmax(0,1fr))}.cdb-over{grid-template-columns:150px minmax(0,1fr)}.cdb-total{grid-column:1 / -1;border-left:0;padding-left:0}}
        @media (max-width:720px){.cdb-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.cdb-proj{grid-template-columns:1fr}.cdb-sum{grid-template-columns:repeat(2,minmax(0,1fr))}.cdb-over{grid-template-columns:1fr;justify-items:center}}
    </style>
    @php($fmt = fn ($m) => \App\Support\Duration::fromMinutes((int) $m))
    @php($me = auth()->user())
    {{-- A client login is sometimes named by its phone number: greet the contact person (or the company) instead. --}}
    @php($who = collect([$me->client?->contact_name, $me->name, $me->client?->name])->map(fn ($n) => trim((string) $n))->first(fn ($n) => $n !== '' && preg_match('/\pL/u', $n)) ?? 'there')
    @php($initials = collect(preg_split('/\s+/', trim($who)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join(''))
    @php($palette = ['#3461d1', '#6b4bd1', '#12804a', '#c2410c', '#0e7490', '#be185d'])
    @php($segments = [['To do', $stats['todo'], '#8aa4e8'], ['In progress', $stats['in_progress'], '#3461d1'], ['On hold', $stats['on_hold'], '#e0a537'], ['Completed', $stats['completed'], '#12804a']])
    @php($circ = 2 * M_PI * 52)

    <div class="cdb-top">
        <div class="cdb-hello">
            <span class="cdb-av">{{ $initials }}</span>
            <div><h1>Welcome back, {{ $who }}!</h1><p>Your tasks, recent activity, and each project's timesheet for review and approval.</p></div>
        </div>
        <div class="cdb-tools">
            @if($allProjects->count() > 1)<select class="cdb-sel" wire:model.live="project" aria-label="Project"><option value="0">All projects</option>@foreach($allProjects as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select>@endif
            <select class="cdb-sel" wire:model.live="days" aria-label="Period">@foreach($periods as $d => $label)<option value="{{ $d }}">{{ $label }}</option>@endforeach</select>
            <div class="cdb-today"><x-icon name="calendar" /><div><small>Today</small><strong>{{ today()->format('d M Y, D') }}</strong></div></div>
        </div>
    </div>

    <div class="cdb-stats">
        <a class="cdb-stat" href="{{ route('client.tasks', ['status' => 'open', 'project' => $project ?: null]) }}"><span class="cdb-ico" style="background:var(--blue-soft);color:var(--blue)"><x-icon name="clipboard" /></span><div><strong>{{ $stats['open'] }}</strong><span>Open</span></div></a>
        <a class="cdb-stat" href="{{ route('client.tasks', ['status' => 'in_progress', 'project' => $project ?: null]) }}"><span class="cdb-ico" style="background:var(--amber-soft);color:var(--amber)"><x-icon name="timer" /></span><div><strong>{{ $stats['in_progress'] }}</strong><span>In progress</span></div></a>
        <a class="cdb-stat" href="{{ route('client.tasks', ['due' => 'overdue', 'project' => $project ?: null]) }}"><span class="cdb-ico" style="background:var(--red-soft);color:var(--red)"><x-icon name="alert" /></span><div><strong @if($stats['overdue']) style="color:var(--red)" @endif>{{ $stats['overdue'] }}</strong><span>Overdue</span></div></a>
        <a class="cdb-stat" href="{{ route('client.tasks', ['status' => 'completed', 'project' => $project ?: null]) }}"><span class="cdb-ico" style="background:var(--green-soft);color:var(--green)"><x-icon name="check-circle" /></span><div><strong>{{ $stats['completed_recent'] }}</strong><span>Completed</span><small>{{ mb_strtolower($periods[$days]) }}</small></div></a>
    </div>

    <section class="cdb-todo">
        <h2><x-icon name="alert" class="icon-sm" />Needs your attention</h2>
        @if(count($todo))
            <div class="cdb-todo-list">
                @foreach($todo as $t)
                    <a class="cdb-ti" href="{{ $t['url'] }}">
                        <span class="ti" style="background:var(--{{ $t['tone'] }}-soft);color:var(--{{ $t['tone'] }})"><x-icon :name="$t['icon']" /></span>
                        <span><strong>{{ $t['title'] }}</strong><small>{{ $t['text'] }}</small></span>
                        <span class="go"><x-icon name="arrow-right" /></span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="cdb-clear"><x-icon name="check-circle" />You are all caught up. Nothing is waiting for you.</div>
        @endif
    </section>

    <div class="cdb-cols">
        <div>
            <section class="cdb-card">
                <div class="cdb-head"><h2>Tasks overview</h2><a class="btn btn-sm" href="{{ route('client.tasks', ['project' => $project ?: null]) }}">Open tasks <x-icon name="arrow-right" class="icon-sm" /></a></div>
                <div class="cdb-over">
                    <div class="cdb-donut">
                        <svg viewBox="0 0 120 120" role="img" aria-label="{{ $stats['percent'] }}% of tasks completed">
                            <circle cx="60" cy="60" r="52" fill="none" stroke="#eef1f6" stroke-width="14"/>
                            @php($offset = 0)
                            @if($stats['total'])
                                @foreach($segments as [$label, $n, $color])
                                    @if($n)
                                        @php($len = $n / $stats['total'] * $circ)
                                        <circle cx="60" cy="60" r="52" fill="none" stroke="{{ $color }}" stroke-width="14" stroke-dasharray="{{ round($len, 2) }} {{ round($circ - $len, 2) }}" stroke-dashoffset="{{ round(-$offset, 2) }}"/>
                                        @php($offset += $len)
                                    @endif
                                @endforeach
                            @endif
                        </svg>
                        <div><strong>{{ $stats['percent'] }}%</strong><span>Completed</span></div>
                    </div>
                    <div class="cdb-leg">
                        @foreach($segments as [$label, $n, $color])<div><span><i style="background:{{ $color }}"></i>{{ $label }}</span><b>{{ $n }}</b></div>@endforeach
                        <div><span><i style="background:#bd3446"></i>Overdue</span><b @if($stats['overdue']) style="color:var(--red)" @endif>{{ $stats['overdue'] }}</b></div>
                    </div>
                    <div class="cdb-total">
                        <small>Total tasks</small><strong>{{ $stats['total'] }}</strong>
                        @if($stats['total'] && ! $stats['open'])<span class="cdb-pill" style="background:var(--green-soft);color:var(--green)"><x-icon name="check-circle" class="icon-sm" />All tasks completed</span>
                        @elseif($stats['overdue'])<span class="cdb-pill" style="background:var(--red-soft);color:var(--red)"><x-icon name="alert" class="icon-sm" />{{ $stats['overdue'] }} overdue</span>
                        @elseif($stats['total'])<span class="cdb-pill" style="background:var(--blue-soft);color:var(--blue)">{{ $stats['open'] }} open</span>@endif
                    </div>
                </div>
            </section>

            <section class="cdb-card">
                <div class="cdb-head"><h2>Timesheet summary <small>({{ today()->format('F Y') }})</small></h2></div>
                <div class="cdb-sum">
                    <div><span class="ci" style="background:var(--blue-soft);color:var(--blue)"><x-icon name="clock" /></span><span><strong>{{ $fmt($summary['worked']) }}</strong><small>Total hours</small></span></div>
                    <div><span class="ci" style="background:var(--violet-soft);color:var(--violet)"><x-icon name="layers" /></span><span><strong>{{ $fmt($summary['billable']) }}</strong><small>Billable hours</small></span></div>
                    <div><span class="ci" style="background:var(--green-soft);color:var(--green)"><x-icon name="check-circle" /></span><span><strong>{{ $fmt($summary['approved_prev']) }}</strong><small>Approved (prev. month)</small></span></div>
                    <div><span class="ci" style="background:var(--amber-soft);color:var(--amber)"><x-icon name="hourglass" /></span><span><strong>{{ $summary['lines'] }}</strong><small>Timesheet entries</small></span></div>
                </div>
            </section>
        </div>

        <section class="cdb-card">
            <div class="cdb-head"><h2>Recent activity</h2><a class="cdb-link" href="{{ route('client.tasks', ['project' => $project ?: null]) }}">View all →</a></div>
            @forelse($activity as $a)
                <div class="cdb-act">
                    <span class="ai" style="{{ $a['kind'] === 'done' ? 'background:var(--green-soft);color:var(--green)' : 'background:var(--blue-soft);color:var(--blue)' }}"><x-icon :name="$a['kind'] === 'done' ? 'check-circle' : 'message'" /></span>
                    <div style="min-width:0"><a href="{{ route('client.tasks', ['task' => $a['task']?->id]) }}">{{ \Illuminate\Support\Str::limit($a['task']?->title, 42) }}</a><small>{{ $a['text'] }}</small></div>
                    <time>{{ $a['at']?->format('d M, h:i A') }}</time>
                </div>
            @empty
                <p class="small muted" style="margin:0">Nothing new for "{{ mb_strtolower($periods[$days]) }}".</p>
            @endforelse
        </section>
    </div>

    <div class="cdb-sec"><h2><x-icon name="layers" />Timesheets</h2></div>
    <div class="cdb-proj">
        @forelse($projects as $row)
            @php($p = $row['project'])
            @php($prev = today()->subMonthNoOverflow())
            <section class="cdb-pc" style="border-left-color:{{ $palette[$p->id % count($palette)] }}">
                <header>
                    <div><h3>{{ $p->name }}</h3>@if($p->status)<span class="cdb-act-tag"><i></i>{{ ucfirst(str_replace('_', ' ', $p->status)) }}</span>@endif</div>
                    <a class="cdb-open" href="{{ route('client.timesheet', ['project' => $p->id]) }}">Open timesheet <x-icon name="arrow-right" class="icon-sm" /></a>
                </header>
                <div class="cdb-row"><span><x-icon name="calendar" class="icon-sm" />{{ today()->format('F Y') }}</span><strong>{{ $fmt($row['now']['billable_minutes']) }} billable · {{ $row['now']['entries'] }} {{ $row['now']['entries'] === 1 ? 'line' : 'lines' }}</strong></div>
                <div class="cdb-row"><span><x-icon name="calendar" class="icon-sm" />{{ $prev->format('F Y') }}</span>
                    <strong>{{ $fmt($row['last']['billable_minutes']) }}
                        @if($row['last']['approved_at'])<span class="cdb-ok">Approved</span>
                        @elseif($row['last']['entries'])<a class="cdb-wait" href="{{ route('client.timesheet', ['project' => $p->id, 'month' => $prev->format('Y-m')]) }}">Waiting for approval</a>
                        @else<span class="muted">—</span>@endif</strong></div>
                @if($row['now']['open_objections'] + $row['last']['open_objections'])<div class="cdb-row"><span>Open objections</span><strong><span class="cdb-warn">{{ $row['now']['open_objections'] + $row['last']['open_objections'] }}</span></strong></div>@endif
            </section>
        @empty
            <section class="cdb-card" style="grid-column:1 / -1"><x-empty title="No projects yet" icon="folder">Your projects appear here once they are set up for you.</x-empty></section>
        @endforelse
    </div>
</div>
