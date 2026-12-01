{{--
    Task discussion (client portal and staff Tasks): comments oldest first, each with its replies; reply, edit and delete your own.
    Needs: $thread, $mode ('client' | 'staff'), $replyTo, $editingComment, $opened; staff also $clientReady and $forClientOk.
--}}
@php($me = auth()->id())
@php($initials = fn ($name) => collect(preg_split('/\s+/', trim((string) $name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('') ?: '?')
@php($canThread = $mode === 'client' || ($clientReady ?? false))
@php($total = $thread->count() + $thread->sum(fn ($c) => $c->relationLoaded('replies') ? $c->replies->count() : 0))
<style>
    .tt{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
    .tt-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px}
    .tt-head h3{margin:0;font-size:15px;font-weight:700;color:var(--ink)}
    .tt-count{font-size:11px;font-weight:700;border-radius:6px;padding:1px 7px;background:var(--blue-soft);color:var(--blue);margin-left:6px}
    .tt-item{display:flex;gap:10px;margin-bottom:12px}
    .tt-av{width:32px;height:32px;border-radius:50%;display:grid;place-items:center;font-size:11.5px;font-weight:700;flex:none;background:var(--green-soft);color:var(--green)}
    .tt-av.client{background:var(--blue-soft);color:var(--blue)}
    .tt-body{flex:1;min-width:0}
    .tt-bubble{background:var(--canvas);border:1px solid var(--line-2);border-radius:4px 12px 12px 12px;padding:9px 12px}
    .tt-bubble.client{background:#eef4ff;border-color:#dbe6ff}
    .tt-bubble.internal{background:#fffaf0;border-color:var(--amber-soft)}
    .tt-meta{display:flex;align-items:center;gap:6px;flex-wrap:wrap;font-size:12px;color:var(--muted);margin-bottom:3px}
    .tt-meta strong{font-size:13px;font-weight:650;color:var(--ink)}
    .tt-tag{font-size:10.5px;font-weight:700;border-radius:5px;padding:1px 6px}
    .tt-tag.client{background:var(--blue-soft);color:var(--blue)}.tt-tag.team{background:var(--green-soft);color:var(--green)}
    .tt-tag.internal{background:var(--amber-soft);color:var(--amber)}.tt-tag.shared{background:var(--green-soft);color:var(--green)}
    .tt-text{font-size:13.5px;line-height:1.55;color:var(--ink);white-space:pre-line;word-wrap:break-word}
    .tt-actions{display:flex;gap:12px;margin:4px 0 0 2px;font-size:12px}
    .tt-actions button{border:0;background:none;padding:0;font:inherit;font-weight:600;color:var(--muted);cursor:pointer}
    .tt-actions button:hover{color:var(--blue)}.tt-actions button.danger:hover{color:var(--red)}
    .tt-replies{margin:8px 0 0;padding-left:12px;border-left:2px solid var(--line)}
    .tt-replies .tt-av{width:26px;height:26px;font-size:10px}
    .tt-box{border:1px solid var(--line);border-radius:12px;background:#fff;padding:8px 10px;transition:border-color .15s}
    .tt-box:focus-within{border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-soft)}
    .tt-box textarea{width:100%;border:0;outline:0;resize:vertical;min-height:44px;font:inherit;font-size:13.5px;line-height:1.5;padding:2px;background:transparent;box-shadow:none}
    .tt-box-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:6px}
    .tt-hint{font-size:11.5px;color:var(--faint)}
    .tt-empty{text-align:center;padding:14px;color:var(--muted);font-size:13px;background:var(--canvas);border-radius:12px;margin-bottom:12px}
</style>
<div class="tt" wire:poll.20s.visible>
    <div class="tt-head"><h3>{{ $mode === 'client' ? 'Discussion' : 'Comments' }}@if($total)<span class="tt-count">{{ $total }}</span>@endif</h3>
        @if($mode === 'staff' && ($forClientOk ?? false))<span class="small">@if($opened->visible_to_client)<span style="color:var(--green);font-weight:600">● Client can see this task</span>@else<span class="muted">○ Hidden from client</span>@endif @if($canManageClient ?? false)<button type="button" class="linklike" wire:click="toggleClient({{ $opened->id }})">{{ $opened->visible_to_client ? 'Hide' : 'Show to client' }}</button>@endif</span>@endif
    </div>

    @forelse($thread as $c)
        @php($items = collect([$c])->concat($canThread && $c->relationLoaded('replies') ? $c->replies : []))
        <div wire:key="tt-{{ $c->id }}">
            @foreach($items as $i => $m)
                @php($isClient = (bool) $m->author?->client_id)
                @php($internal = $mode === 'staff' && ($forClientOk ?? false) && ! $isClient && ! ($m->visible_to_client ?? false))
                @if($i === 1)<div class="tt-replies">@endif
                <div class="tt-item" wire:key="ttm-{{ $m->id }}">
                    <span @class(['tt-av', 'client' => $isClient]) title="{{ $m->author?->name }}">{{ $initials($m->author?->name ?? 'Former user') }}</span>
                    <div class="tt-body">
                        @if($editingComment === $m->id)
                            <form wire:submit="saveEdit" class="tt-box" x-on:keydown.ctrl.enter.prevent="$wire.saveEdit()" x-on:keydown.meta.enter.prevent="$wire.saveEdit()">
                                <textarea wire:model="editBody" rows="2" autofocus aria-label="Edit comment"></textarea>
                                @error('editBody')<div class="small" style="color:var(--red)">{{ $message }}</div>@enderror
                                <div class="tt-box-foot"><span class="tt-hint">Ctrl + Enter to save</span><span><button type="button" class="btn btn-sm" wire:click="$set('editingComment', null)">Cancel</button> <button class="btn btn-sm btn-primary">Save</button></span></div>
                            </form>
                        @else
                            <div @class(['tt-bubble', 'client' => $isClient, 'internal' => $internal])>
                                <div class="tt-meta"><strong>{{ $m->author?->name ?? 'Former user' }}</strong>
                                    @if($mode === 'client')<span @class(['tt-tag', 'client' => $isClient, 'team' => ! $isClient])>{{ $isClient ? ($m->user_id === $me ? 'You' : 'Your team') : 'Team' }}</span>
                                    @elseif($isClient)<span class="tt-tag client">Client</span>
                                    @elseif($forClientOk ?? false)<span @class(['tt-tag', 'internal' => $internal, 'shared' => ! $internal])>{{ $internal ? 'Internal' : 'Client can see' }}</span>@endif
                                    <span title="{{ $m->created_at->format('d M Y, h:i A') }}">· {{ $m->created_at->diffForHumans() }}</span>@if($m->updated_at && $m->updated_at->gt($m->created_at->copy()->addSeconds(5)))<span>· edited</span>@endif
                                </div>
                                <div class="tt-text">{{ $m->body }}</div>
                            </div>
                            <div class="tt-actions">
                                @if($canThread && $i === 0 && $replyTo !== $c->id)<button type="button" wire:click="startReply({{ $c->id }})">Reply</button>@endif
                                @if($m->user_id === $me)<button type="button" wire:click="startEdit({{ $m->id }})">Edit</button><button type="button" class="danger" wire:click="deleteComment({{ $m->id }})" wire:confirm="Delete this comment{{ $i === 0 && $c->relationLoaded('replies') && $c->replies->isNotEmpty() ? ' and its replies' : '' }}?">Delete</button>@endif
                            </div>
                        @endif
                    </div>
                </div>
                @if($i > 0 && $loop->last)</div>@endif
            @endforeach
            @if($canThread && $replyTo === $c->id)
                <div class="{{ $items->count() > 1 ? '' : 'tt-replies' }}" style="margin:-4px 0 12px 42px">
                    <form wire:submit="addReply" class="tt-box" x-on:keydown.ctrl.enter.prevent="$wire.addReply()" x-on:keydown.meta.enter.prevent="$wire.addReply()">
                        <textarea wire:model="reply" rows="2" autofocus placeholder="Write a reply…" aria-label="Reply"></textarea>
                        @error('reply')<div class="small" style="color:var(--red)">{{ $message }}</div>@enderror
                        <div class="tt-box-foot"><span class="tt-hint">@if($mode === 'staff'){{ $c->visible_to_client ? 'The client will see this reply.' : 'Internal reply — the client will not see it.' }} · @endif Ctrl + Enter to send</span><span><button type="button" class="btn btn-sm" wire:click="$set('replyTo', null)">Cancel</button> <button class="btn btn-sm btn-primary" wire:loading.attr="disabled">Reply</button></span></div>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="tt-empty">{{ $mode === 'client' ? 'No comments yet. Ask a question or share feedback — the team is told right away.' : 'No comments yet.' }}</div>
    @endforelse

    <form wire:submit="addComment" class="tt-box" x-on:keydown.ctrl.enter.prevent="$wire.addComment()" x-on:keydown.meta.enter.prevent="$wire.addComment()">
        <textarea wire:model="comment" rows="2" placeholder="{{ $mode === 'client' ? 'Ask a question, share feedback or request a change…' : 'Write a comment…' }}" aria-label="Add a comment"></textarea>
        @error('comment')<div class="small" style="color:var(--red)">{{ $message }}</div>@enderror
        <div class="tt-box-foot">
            @if($mode === 'staff' && ($forClientOk ?? false))
                <label class="small" style="display:inline-flex;align-items:center;gap:6px;margin:0;cursor:pointer"><input type="checkbox" wire:model="commentForClient"> Client can see this comment @unless($opened->visible_to_client)<span class="muted">(task is hidden from the client)</span>@endunless</label>
            @else<span class="tt-hint">Ctrl + Enter to send</span>@endif
            <button class="btn btn-sm btn-primary" wire:loading.attr="disabled"><x-icon name="message" class="icon-sm" />{{ $mode === 'client' ? 'Post comment' : 'Post' }}</button>
        </div>
    </form>
</div>
