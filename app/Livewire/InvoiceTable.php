<?php

namespace App\Livewire;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceTable extends Component
{
    use StaffOnly, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $month = '';
    public string $year = '';
    public string $status = '';

    public function updated($name): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $invoices = Invoice::with('lease.user', 'lease.room')
            ->when($this->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('number', 'like', "%$s%")
                ->orWhereHas('lease.user', fn ($u) => $u->where('name', 'like', "%$s%"))))
            ->when($this->month, fn ($q, $m) => $q->where('month', $m))
            ->when($this->year, fn ($q, $y) => $q->where('year', $y))
            ->when($this->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('year')->orderByDesc('month')->orderByDesc('id')
            ->paginate(10);

        return view('livewire.invoice-table', [
            'invoices' => $invoices,
            'years' => Invoice::select('year')->distinct()->orderByDesc('year')->pluck('year'),
        ]);
    }
}
