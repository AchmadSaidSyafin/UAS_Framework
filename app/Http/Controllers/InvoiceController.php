<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Lease;
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(private InvoiceService $service) {}

    /** Daftar & filter tagihan ditampilkan oleh komponen Livewire InvoiceTable. */
    public function index()
    {
        Invoice::markLate();

        return view('invoices.index');
    }

    public function create()
    {
        return view('invoices.create', [
            'leases' => Lease::aktif()->with('user', 'room')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2020,2100'],
        ]);

        $this->service->createManual(Lease::findOrFail($data['lease_id']), (int) $data['month'], (int) $data['year']);

        return redirect()->route('invoices.index')->with('success', 'Tagihan berhasil dibuat.');
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2020,2100'],
        ]);

        $count = $this->service->generateForMonth((int) $data['month'], (int) $data['year']);

        return back()->with('success', $count > 0
            ? "$count tagihan baru berhasil dibuat."
            : 'Tidak ada tagihan baru. Semua masa sewa aktif sudah memiliki tagihan untuk periode ini.');
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load('lease.user', 'lease.room.property', 'payments.verifier');

        return view('invoices.show', compact('invoice'));
    }

    public function destroy(Invoice $invoice)
    {
        $this->authorize('manage', $invoice);

        if ($invoice->payments()->exists()) {
            return back()->with('error', 'Tagihan yang sudah memiliki pembayaran tidak dapat dihapus.');
        }

        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Tagihan berhasil dihapus.');
    }
}
