<?php

namespace App\Livewire\Client;

use App\Livewire\Concerns\WithPaginationNoUrl as WithPagination;
use App\Models\BillingInvoice;
use Livewire\Component;

/** The client's invoices (from their billing customer), 10 a page, with balance due and a printable copy. */
class Invoices extends Component
{
    use WithPagination;

    /** The app's compact pager (‹ 1 2 ›), not Laravel's unstyled default. */
    public function paginationView(): string
    {
        return 'components.pager';
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user?->client_id, 403);
        $customerId = $user->client?->billing_customer_id;
        $invoices = $customerId
            ? BillingInvoice::with(['items.tax', 'payments', 'creditNotes', 'project'])->where('customer_id', $customerId)->where('status', '!=', 'Draft')->orderByDesc('issue_date')->orderByDesc('id')->paginate(10)
            : BillingInvoice::whereRaw('1 = 0')->paginate(10);

        return view('livewire.client.invoices', ['invoices' => $invoices])->layout('layouts.client')->title('Invoices');
    }
}
