<div class="cts">
    <style>
        .cts{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
        .cts-head{display:flex;align-items:center;gap:16px;margin-bottom:20px}
        .cts-ico{width:52px;height:52px;border-radius:14px;background:var(--blue);color:#fff;display:grid;place-items:center;flex:none}.cts-ico svg{width:26px;height:26px}
        .cts-head h1{margin:0;font-size:30px;font-weight:800;letter-spacing:-.02em;color:var(--navy);line-height:1.15}
        .cts-head p{margin:3px 0 0;color:var(--muted);font-size:14px}
        .cts-card{background:#fff;border:1px solid var(--line);border-radius:18px;box-shadow:0 8px 28px rgba(16,30,54,.05)}
        .cts-bar{padding:18px 20px;margin-bottom:18px}
        .cts-pick{display:flex;align-items:center;gap:18px;flex-wrap:wrap;padding-bottom:16px;border-bottom:1px solid var(--line-2);margin-bottom:16px}
        .cts-pick label{display:flex;align-items:center;gap:14px;font-weight:800;color:var(--ink-2);font-size:14.5px}
        .cts-pick .grow{flex:1;min-width:260px}.cts-pick .grow .cts-sel{flex:1}
        .cts-sel{position:relative;display:flex;align-items:center;min-width:220px}
        .cts-sel>svg{position:absolute;left:14px;width:20px;height:20px;color:var(--blue);pointer-events:none}
        .cts-sel>svg.chev{left:auto;right:14px;width:18px;height:18px;color:var(--ink-2)}
        .cts-sel select{-webkit-appearance:none;appearance:none;width:100%;height:46px;border:1px solid var(--line);border-radius:10px;background:#fff;padding:0 40px 0 44px;font:inherit;font-weight:600;font-size:14.5px;color:var(--ink);cursor:pointer}
        .cts-dl{display:inline-flex;align-items:center;gap:8px;height:40px;padding:0 16px;border:1px solid var(--line);border-radius:10px;background:#fff;color:var(--blue);font-weight:700;font-size:13.5px;text-decoration:none;white-space:nowrap}.cts-dl:hover{border-color:#b9c9e6;background:#f7faff}.cts-dl svg{width:17px;height:17px}
        .cts-link{background:none;border:0;padding:0;font:inherit;font-size:13px;font-weight:700;color:var(--blue);cursor:pointer;text-decoration:underline}
        .cts-sep{width:1px;align-self:stretch;background:var(--line-2)}
        .cts-row{display:flex;align-items:stretch;gap:16px;flex-wrap:wrap}
        .cts-stats{display:flex;gap:16px;flex:1;flex-wrap:wrap;min-width:0}
        .cts-stat{flex:1;min-width:200px;display:flex;align-items:center;gap:16px;border:1px solid var(--line);border-radius:14px;padding:14px 18px;background:#fff}
        .cts-stat.hl{background:#eaf1ff;border-color:#c9daf8}
        .cts-si{width:50px;height:50px;border-radius:12px;background:#eef2f8;color:var(--blue);display:grid;place-items:center;flex:none}.cts-si svg{width:26px;height:26px}
        .cts-stat.hl .cts-si{background:#dbe8ff}
        .cts-stat div>span{display:block;font-size:13.5px;color:var(--ink-2)}
        .cts-stat b{display:block;font-size:25px;font-weight:800;color:var(--navy);margin-top:1px;line-height:1.2}
        .cts-act{display:flex;flex-direction:column;align-items:flex-end;justify-content:center;gap:8px;min-width:170px}
        .cts-approve{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:40px;padding:0 18px;border:0;border-radius:10px;background:var(--blue);color:#fff;font:inherit;font-weight:700;font-size:14px;cursor:pointer;box-shadow:0 4px 12px rgba(52,97,209,.25)}
        .cts-approve:disabled{opacity:.5;cursor:not-allowed;box-shadow:none}.cts-approve svg{width:17px;height:17px}
        .cts-note{font-size:13px;font-weight:700;border-radius:999px;padding:5px 14px;background:#f1f4f9;color:var(--ink-2)}
        .cts-note.ok{background:var(--green-soft);color:var(--green)}.cts-note.warn{background:var(--amber-soft);color:#b45309}
        .cts-tablecard{padding:6px 12px 12px;overflow:hidden}
        .cts-wrap{overflow-x:auto}
        .cts-t{width:100%;border-collapse:separate;border-spacing:0;min-width:980px}
        .cts-t th{background:#f3f6fb;color:var(--ink-2);font-size:14px;font-weight:800;text-align:left;padding:13px 14px;white-space:nowrap}
        .cts-t th:first-child{border-radius:12px 0 0 12px}.cts-t th:last-child{border-radius:0 12px 12px 0}
        .cts-t td{padding:14px;border-bottom:1px solid var(--line-2);font-size:14px;color:var(--ink-2);vertical-align:middle}
        .cts-t tbody tr:last-child td{border-bottom:0}
        .cts-t .nw{white-space:nowrap}
        .cts-t .dev{font-weight:800;color:var(--ink);white-space:nowrap}
        .cts-t .task{font-size:13px;line-height:1.45;max-width:460px;white-space:normal;color:var(--ink)}
        .cts-t .task small{display:block;color:var(--muted)}
        .cts-done{display:inline-flex;align-items:center;gap:5px;background:var(--green-soft);color:var(--green);font-weight:700;border-radius:999px;padding:3px 12px;font-size:13px}.cts-done svg{width:15px;height:15px}
        .cts-st{display:inline-block;background:#f1f4f9;color:var(--ink-2);font-weight:600;border-radius:999px;padding:3px 12px;font-size:13px}
        .cts-rv{display:inline-block;background:#eef1f7;color:var(--ink-2);border-radius:8px;padding:5px 12px;font-size:12.5px;white-space:nowrap}
        .cts-rv.ok{background:var(--green-soft);color:var(--green);font-weight:700}.cts-rv.open{background:var(--amber-soft);color:#b45309;font-weight:700}
        .cts-btn{display:inline-flex;align-items:center;gap:6px;height:30px;padding:0 12px;border-radius:8px;border:1px solid var(--line);background:#fff;color:var(--ink);font:inherit;font-weight:600;font-size:13px;cursor:pointer}
        .cts-btn svg{width:15px;height:15px}.cts-btn.pri{background:var(--blue);border-color:var(--blue);color:#fff;min-width:44px;justify-content:center}
        .cts-acts{display:flex;gap:6px;white-space:nowrap}
        .cts-obj{margin-top:6px;padding:5px 10px;border-left:3px solid var(--line);font-size:12.5px;background:#fafbfd;border-radius:0 8px 8px 0}
    </style>
    @php($fmt = fn ($m) => \App\Support\Duration::fromMinutes((int) $m))
    @php($monthOptions = collect(range(-1, 23))->map(fn ($i) => today()->startOfMonth()->subMonths($i))->keyBy(fn ($d) => $d->format('Y-m')))
    @php($monthOptions = $monthOptions->has($month) ? $monthOptions : $monthOptions->put($month, \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->startOfMonth())->sortKeysDesc())
    <div class="cts-head"><span class="cts-ico"><x-icon name="clock" /></span><div><h1>Timesheet</h1><p>Every line of work on your project. Something not right? Use “Object” on that line — the team answers here. When the month is right, approve it.</p></div></div>
    <x-errors />
    <section class="cts-card cts-bar">
        <div class="cts-pick">
            <label class="grow">Project <span class="cts-sel"><x-icon name="layers" /><select wire:model.live="project" aria-label="Project">@foreach($projects as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select><x-icon name="chevron-down" class="chev" /></span></label>
            <span class="cts-sep"></span>
            <label>Month <span class="cts-sel"><x-icon name="calendar" /><select wire:model.live="month" aria-label="Month">@foreach($monthOptions as $key => $d)<option value="{{ $key }}">{{ $d->format('F, Y') }}</option>@endforeach</select><x-icon name="chevron-down" class="chev" /></span></label>
            @if($projectModel)<a class="cts-dl" href="{{ route('client.timesheet.export', ['project' => $projectModel->id, 'month' => $month]) }}"><x-icon name="download" />Download Excel</a>@endif
        </div>
        @if($summary)
            <div class="cts-row">
                <div class="cts-stats">
                    @if($summary['opening_minutes'])<div class="cts-stat"><span class="cts-si"><x-icon name="clock" /></span><div><span>Previous (carried in)</span><b>{{ $fmt($summary['opening_minutes']) }}</b></div></div>@endif
                    <div class="cts-stat"><span class="cts-si"><x-icon name="calendar" /></span><div><span>This month</span><b>{{ $fmt(($summary['month_billable_minutes'] ?? 0)) }}</b></div></div>
                    <div class="cts-stat hl"><span class="cts-si"><x-icon name="timer" /></span><div><span>{{ ($summary['cap_applied'] ?? 0) ? 'Invoiced (up to '.$fmt(($summary['cap_minutes'] ?? 0)).')' : 'Total billable' }}</span><b>{{ $fmt($summary['billable_minutes']) }}</b></div></div>
                    @if(($summary['carry_minutes'] ?? 0))<div class="cts-stat"><span class="cts-si"><x-icon name="clock" /></span><div><span>Carried to next month</span><b>{{ $fmt(($summary['carry_minutes'] ?? 0)) }}</b></div></div>@endif
                    <div class="cts-stat"><span class="cts-si"><x-icon name="layers" /></span><div><span>Lines reviewed</span><b>{{ ($summary['approved_lines'] ?? 0) }} / {{ $summary['entries'] }}</b></div></div>
                </div>
                <span class="cts-sep"></span>
                <div class="cts-act">
                    @if($summary['open_objections'])<span class="cts-note warn">Open objections {{ $summary['open_objections'] }}</span>@endif
                    @if($summary['approved_at'])<span class="cts-note ok">Approved by {{ $summary['approved_by'] }} on {{ $summary['approved_at']->format('d M Y') }}@if(($summary['cap_minutes'] ?? 0) > 0) · {{ ($summary['approved_mode'] ?? 0) === 'all' ? 'all hours incl. extra work' : 'monthly cap' }}@endif</span>
                    @elseif($summary['entries'])<button class="cts-approve" wire:click="openApprove" @if(($summary['cap_minutes'] ?? 0) <= 0) wire:confirm="Approve this month's timesheet ({{ $fmt($summary['billable_minutes']) }} billable)?" @endif @disabled($summary['open_objections'])><x-icon name="check" />Approve this month</button>
                        @if($summary['open_objections'])<span class="small muted">You can approve once the open objections are answered.</span>@endif
                        @php($pendingOk = $entries->whereNull('client_approved_at')->filter(fn ($e) => $e->objections->where('status', 'open')->isEmpty())->count())
                        @if($pendingOk > 0)<button type="button" class="cts-link" wire:click="approveAllLines" wire:confirm="Mark all {{ $pendingOk }} lines without an objection as OK?">Mark all {{ $pendingOk }} lines OK</button>@endif
                    @endif
                </div>
            </div>
        @endif
    </section>
    @if($projectModel)
    <section class="cts-card cts-tablecard">
        <div class="cts-wrap"><table class="cts-t">
            <thead><tr><th>Date</th>@if($projectModel->client_sees_developer)<th>Developer</th>@endif<th>Task</th><th>Time</th><th>Billable</th><th>Status</th><th>Stage</th><th>Your Review</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($entries as $e)
                @php($open = $e->objections->firstWhere('status', 'open'))
                <tr wire:key="ce-{{ $e->id }}">
                    <td class="nw">{{ $e->work_date->format('D d M') }}</td>
                    @if($projectModel->client_sees_developer)<td class="dev">{{ $e->developer() }}</td>@endif
                    <td class="task">{{ $e->description }}@if($e->remarks)<small>{{ $e->remarks }}</small>@endif
                        @foreach($e->objections as $o)
                            <div class="cts-obj" style="border-left-color:{{ $o->status === 'open' ? 'var(--amber)' : ($o->status === 'accepted' ? 'var(--green)' : 'var(--line)') }}">
                                <strong>Your objection</strong> ({{ $o->created_at->format('d M') }}): “{{ $o->reason }}”
                                @if($o->status === 'open')<br><span class="muted">Waiting for the team's answer.</span>
                                @else<br><strong>{{ $o->status === 'accepted' ? 'Accepted' : 'Answer' }}</strong> from {{ $o->responder?->name }}: {{ $o->response }}
                                @endif
                            </div>
                        @endforeach</td>
                    <td class="nw">{{ $e->start_time ? substr($e->start_time, 0, 5) : '' }}{{ $e->end_time ? '–'.substr($e->end_time, 0, 5) : '' }}</td>
                    <td class="nw">{{ $fmt($e->billable_minutes) }}</td>
                    <td>@if($e->status)<span class="{{ strcasecmp($e->status, 'done') === 0 ? 'cts-done' : 'cts-st' }}">@if(strcasecmp($e->status, 'done') === 0)<x-icon name="check" />@endif{{ $e->status }}</span>@else—@endif</td>
                    <td class="nw">{{ $e->stage ?: '—' }}</td>
                    <td>
                        @if($summary['approved_at'] || $e->client_approved_at)<span class="cts-rv ok">✓ OK{{ $e->client_approved_at && ! $summary['approved_at'] ? ' · '.$e->client_approved_at->format('d M') : '' }}</span>
                        @elseif($open)<span class="cts-rv open">Objection open</span>
                        @else<span class="cts-rv">Not reviewed</span>@endif
                    </td>
                    <td>@if(! $summary['approved_at'] && ! $open)
                        <div class="cts-acts">
                        @if($e->client_approved_at)<button class="cts-btn" wire:click="approveLine({{ $e->id }}, false)" title="Take the OK back">Undo</button>
                        @else<button class="cts-btn pri" wire:click="approveLine({{ $e->id }}, true)">OK</button>@endif
                        <button class="cts-btn" wire:click="openObjection({{ $e->id }})"><x-icon name="message" />Object</button></div>@endif</td>
                </tr>
            @empty
                <tr><td colspan="9"><x-empty title="Nothing logged this month" icon="clock" /></td></tr>
            @endforelse
            </tbody>
        </table></div>
    </section>
    @endif

    @if($approving && $summary)
        <x-modal title="Approve this month">
            <div class="modal-body">
                <p class="small muted">Choose what you are approving for {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}.</p>
                <label class="check" style="display:flex;gap:10px;align-items:flex-start;margin:10px 0"><input type="radio" wire:model.live="approveMode" value="all">
                    <span><strong>Billable hours incl. extra work</strong> — {{ $fmt(($summary['available_minutes'] ?? 0)) }}<br><small class="muted">Every hour worked (previous + this month) is approved and invoiced now.</small></span></label>
                <label class="check" style="display:flex;gap:10px;align-items:flex-start;margin:10px 0"><input type="radio" wire:model.live="approveMode" value="cap">
                    <span><strong>Monthly invoice hours (cap)</strong> — {{ $fmt(min(($summary['available_minutes'] ?? 0), ($summary['cap_minutes'] ?? 0))) }}<br><small class="muted">Only the monthly hours are approved{{ ($summary['available_minutes'] ?? 0) > ($summary['cap_minutes'] ?? 0) ? '; '.$fmt(($summary['available_minutes'] ?? 0) - ($summary['cap_minutes'] ?? 0)).' carries to next month' : '' }}.</small></span></label>
            </div>
            <div class="modal-foot"><button type="button" class="btn" wire:click="$set('approving', false)">Cancel</button><button type="button" class="btn btn-primary" wire:click="approve" wire:loading.attr="disabled">Approve</button></div>
        </x-modal>
    @endif

    @if($objectingEntry)
        <x-modal title="Object to this line">
            <form wire:submit="object"><div class="modal-body"><x-errors />
                <p style="margin-top:0" class="small">{{ $objectingEntry->work_date->format('d M Y') }} · {{ \Illuminate\Support\Str::limit($objectingEntry->description, 140) }} · billed {{ $fmt($objectingEntry->billable_minutes) }}</p>
                <div class="form-grid">
                    <x-field label="What is wrong?" name="reason" full><textarea wire:model="reason" rows="3" placeholder="e.g. The meeting took 20 minutes, not 45."></textarea></x-field>
                    <x-field label="Should be (minutes)" name="proposed" hint="optional"><input type="number" min="0" wire:model="proposed"></x-field>
                </div></div>
            <div class="modal-foot"><button type="button" class="btn" wire:click="$set('objecting', null)">Cancel</button><button class="btn btn-primary" wire:loading.attr="disabled">Send objection</button></div></form>
        </x-modal>
    @endif
</div>
