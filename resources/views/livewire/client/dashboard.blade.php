<div>
    @php($fmt = fn ($m) => \App\Support\Duration::fromMinutes((int) $m))
    <div class="page-head"><div><h1>Dashboard</h1><p>Your tasks, recent activity, and each project's timesheet for review and approval.</p></div></div>
    <div class="grid grid-2" style="margin-bottom:16px">
        <section class="card">
            <div class="card-head"><div><h2>Tasks</h2><p>Your projects' work at a glance</p></div><a class="btn btn-sm btn-primary" href="{{ route('client.tasks') }}">Open tasks</a></div>
            <div class="card-body" style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;text-align:center">
                <a href="{{ route('client.tasks', ['status' => 'open']) }}" style="text-decoration:none;color:inherit"><strong style="font-size:24px;display:block">{{ $taskCounts['open'] }}</strong><small class="muted">Open</small></a>
                <a href="{{ route('client.tasks', ['status' => 'in_progress']) }}" style="text-decoration:none;color:inherit"><strong style="font-size:24px;display:block;color:var(--green)">{{ $taskCounts['in_progress'] }}</strong><small class="muted">In progress</small></a>
                <a href="{{ route('client.tasks', ['due' => 'overdue']) }}" style="text-decoration:none;color:inherit"><strong style="font-size:24px;display:block;{{ $taskCounts['overdue'] ? 'color:var(--red)' : '' }}">{{ $taskCounts['overdue'] }}</strong><small class="muted">Overdue</small></a>
                <a href="{{ route('client.tasks', ['status' => 'completed']) }}" style="text-decoration:none;color:inherit"><strong style="font-size:24px;display:block">{{ $taskCounts['done_week'] }}</strong><small class="muted">Done this week</small></a>
            </div>
        </section>
        <section class="card">
            <div class="card-head"><div><h2>Recent activity</h2><p>Last 14 days</p></div></div>
            <div class="card-body">
                @forelse($activity as $a)
                    <div class="list-row"><span><a href="{{ route('client.tasks', ['task' => $a['task']?->id]) }}">{{ \Illuminate\Support\Str::limit($a['task']?->title, 40) }}</a><small class="muted" style="display:block">{{ $a['text'] }}</small></span><small class="muted nowrap">{{ $a['at']?->format('d M, h:i A') }}</small></div>
                @empty
                    <p class="small muted" style="margin:0">Nothing new in the last 14 days.</p>
                @endforelse
            </div>
        </section>
    </div>
    <h2 style="margin:6px 0 10px">Timesheets</h2>
    <div class="grid grid-2">
        @forelse($projects as $row)
            @php($p = $row['project'])
            <section class="card">
                <div class="card-head"><div><h2>{{ $p->name }}</h2><p>{{ $p->status ? ucfirst(str_replace('_', ' ', $p->status)) : '' }}</p></div><a class="btn btn-sm btn-primary" href="{{ route('client.timesheet', ['project' => $p->id]) }}">Open timesheet</a></div>
                <div class="card-body">
                    <div class="list-row"><span>{{ today()->format('F Y') }}</span><strong>{{ $fmt($row['now']['billable_minutes']) }} billable · {{ $row['now']['entries'] }} lines</strong></div>
                    <div class="list-row"><span>{{ today()->subMonthNoOverflow()->format('F Y') }}</span><strong>{{ $fmt($row['last']['billable_minutes']) }} · @if($row['last']['approved_at'])<span style="color:var(--green)">approved</span>@elseif($row['last']['entries'])<a href="{{ route('client.timesheet', ['project' => $p->id, 'month' => today()->subMonthNoOverflow()->format('Y-m')]) }}">waiting for your approval</a>@else — @endif</strong></div>
                    @if($row['now']['open_objections'] + $row['last']['open_objections'])<div class="list-row"><span>Open objections</span><strong style="color:var(--amber)">{{ $row['now']['open_objections'] + $row['last']['open_objections'] }}</strong></div>@endif
                </div>
            </section>
        @empty
            <section class="card"><x-empty title="No projects yet" icon="folder">Your projects appear here once they are set up for you.</x-empty></section>
        @endforelse
    </div>
</div>
