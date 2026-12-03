<div class="civ">
    <style>
        .civ{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
        .civ-head{display:flex;align-items:center;gap:16px;margin-bottom:20px}
                .civ-ico{width:52px;height:52px;border-radius:14px;background:var(--blue);color:#fff;display:grid;place-items:center;flex:none}.civ-ico svg{width:26px;height:26px}
        .civ-head h1{margin:0;font-size:30px;font-weight:800;letter-spacing:-.02em;color:var(--navy);line-height:1.15}
        .civ-head p{margin:3px 0 0;color:var(--muted);font-size:14px}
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
        @media (max-width:760px){.civ-head h1{font-size:24px}}
    </style>

    <div class="civ-head"><span class="civ-ico"><x-icon name="receipt" /></span><div><h1>Invoices</h1><p>Your invoices and what is still due.</p></div></div>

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
