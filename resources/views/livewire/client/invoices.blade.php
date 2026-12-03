<div class="civ">
    <style>
        .civ{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
        .civ-head{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:22px;overflow:hidden}
        .civ-title{display:flex;align-items:center;gap:18px}
        .civ-ico{width:64px;height:64px;border-radius:18px;background:var(--blue-soft);color:var(--navy);display:grid;place-items:center;flex:none}
        .civ-ico svg{width:32px;height:32px}
        .civ-title h1{margin:0;font-size:30px;font-weight:800;letter-spacing:-.02em;color:var(--navy);line-height:1.15}
        .civ-title p{margin:4px 0 0;color:var(--muted);font-size:15px}
        .civ-art{width:230px;height:110px;flex:none}
        .civ-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:16px 18px 18px;box-shadow:0 8px 28px rgba(16,30,54,.05)}
        .civ-wrap{overflow-x:auto}
        .civ-t{width:100%;border-collapse:separate;border-spacing:0;min-width:820px}
        .civ-t th{background:#f3f6fb;color:var(--ink-2);font-size:12.5px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;text-align:left;padding:14px 16px;white-space:nowrap}
        .civ-t th:first-child{border-radius:12px 0 0 12px}.civ-t th:last-child{border-radius:0 12px 12px 0}
        .civ-t td{padding:15px 16px;border-bottom:1px solid var(--line-2);font-size:14.5px;color:var(--ink-2);vertical-align:middle;white-space:nowrap}
        .civ-t tr:last-child td{border-bottom:0}
        .civ-t tbody tr:hover td{background:#fafcff}
        .civ-t .num{text-align:left}
        .civ-t strong{color:var(--ink);font-weight:800}
        .civ-no{font-weight:800;color:var(--ink)}
        .civ-pill{display:inline-block;font-size:13.5px;font-weight:700;border-radius:999px;padding:5px 18px}
        .civ-pill.sent,.civ-pill.paid{background:var(--green-soft);color:var(--green)}
        .civ-pill.partial{background:var(--amber-soft);color:#b45309}
        .civ-pill.unpaid{background:var(--red-soft);color:var(--red)}
        .civ-btn{display:inline-flex;align-items:center;gap:8px;border:1px solid var(--line);border-radius:10px;background:#fff;color:var(--blue);font-weight:700;font-size:14px;padding:8px 16px;text-decoration:none;box-shadow:0 1px 2px rgba(16,30,54,.05)}
        .civ-btn:hover{border-color:#b9c9e6;background:#f7faff}.civ-btn svg{width:18px;height:18px}
        .civ-foot .pager-btn{min-width:36px;height:36px;border-radius:10px;font-size:14px}.civ-foot .pager-btn.is-on{background:var(--blue);border-color:var(--blue);color:#fff}
        .civ-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:14px;padding-top:6px;color:var(--muted);font-size:14px;flex-wrap:wrap}
        @media (max-width:760px){.civ-art{display:none}.civ-title h1{font-size:24px}}
    </style>

    <div class="civ-head">
        <div class="civ-title">
            <span class="civ-ico"><x-icon name="receipt" /></span>
            <div><h1>Invoices</h1><p>Your invoices and what is still due.</p></div>
        </div>
        <svg class="civ-art" viewBox="0 0 230 110" fill="none" aria-hidden="true">
            <path d="M14 96c-6-26 0-46 14-58 4 16 2 34-14 58Z" fill="#cfdcf8"/><path d="M36 100c-2-22 6-38 22-46 0 16-6 32-22 46Z" fill="#dbe6fb"/>
            <path d="M216 96c6-26 0-46-14-58-4 16-2 34 14 58Z" fill="#cfdcf8"/><path d="M194 100c2-22-6-38-22-46 0 16 6 32 22 46Z" fill="#dbe6fb"/>
            <rect x="52" y="20" width="118" height="70" rx="6" fill="#dfe8fb" transform="rotate(-6 111 55)"/>
            <rect x="46" y="12" width="104" height="72" rx="6" fill="#fff" stroke="#c4d3f3" transform="rotate(-6 98 48)"/>
            <text x="82" y="34" font-size="9" font-weight="800" fill="#3461d1" transform="rotate(-6 98 48)" font-family="Inter,Arial,sans-serif">INVOICE</text>
            <g transform="rotate(-6 98 48)" stroke="#c4d3f3" stroke-width="3" stroke-linecap="round"><path d="M62 46h60M62 56h48M62 66h56"/></g>
            <circle cx="150" cy="74" r="16" fill="#3461d1"/><path d="m142 74 6 6 11-12" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M60 94h124l8 8H52z" fill="#3461d1"/><rect x="66" y="82" width="112" height="12" rx="3" fill="#2a4fb0"/>
        </svg>
    </div>

    <section class="civ-card">
        <div class="civ-wrap"><table class="civ-t">
            <thead><tr><th>Invoice</th><th>Date</th><th>Project</th><th>Total</th><th>Paid</th><th>Due</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($invoices as $inv)
                @php($tone = match ($inv->status) { 'Partially Paid' => 'partial', 'Paid' => 'paid', 'Unpaid' => 'unpaid', default => 'sent' })
                <tr wire:key="inv-{{ $inv->id }}">
                    <td class="civ-no">{{ $inv->number() }}</td>
                    <td>{{ $inv->issue_date->format('d M Y') }}</td>
                    <td>{{ $inv->project?->name ?? '—' }}</td>
                    <td><strong>₹{{ number_format($inv->total(), 2) }}</strong></td>
                    <td>{{ number_format($inv->paidAmount(), 2) }}</td>
                    <td><strong>{{ number_format(max(0, $inv->due()), 2) }}</strong></td>
                    <td><span class="civ-pill {{ $tone }}">{{ $inv->status }}</span></td>
                    <td><a class="civ-btn" href="{{ route('client.invoices.print', $inv) }}" target="_blank"><x-icon name="file" />View / PDF</a></td>
                </tr>
            @empty
                <tr><td colspan="8"><x-empty title="No invoices yet" icon="receipt" /></td></tr>
            @endforelse
            </tbody>
        </table></div>
        @if($invoices->total())
            <div class="civ-foot">
                <span>Showing {{ $invoices->firstItem() }}–{{ $invoices->lastItem() }} of {{ $invoices->total() }} {{ $invoices->total() === 1 ? 'invoice' : 'invoices' }}</span>
                {{ $invoices->links() }}
            </div>
        @endif
    </section>
</div>
