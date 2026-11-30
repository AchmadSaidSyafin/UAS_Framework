<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Portal khusus Penghuni: semua query dibatasi pada data milik penghuni yang login. */
class PortalController extends Controller
{
    public function room(Request $request)
    {
        $lease = $request->user()->activeLease()->with('room.property', 'room.amenities')->first();

        $past = $request->user()->leases()->with('room.property')->where('status', '!=', 'aktif')
            ->orderByDesc('start_date')->get();

        return view('portal.room', compact('lease', 'past'));
    }

    public function invoices(Request $request)
    {
        Invoice::markLate();

        $invoices = $this->ownInvoices($request)->with('lease.room')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('year')->orderByDesc('month')->paginate(10)->withQueryString();

        return view('portal.invoices', compact('invoices'));
    }

    public function invoice(Request $request, Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load('lease.room.property', 'payments.verifier');

        return view('portal.invoice', compact('invoice'));
    }

    /** Menu "Pembayaran": tagihan yang dapat dibayar dan yang sedang diverifikasi. */
    public function pay(Request $request)
    {
        Invoice::markLate();

        $payable = $this->ownInvoices($request)->with('lease.room', 'latestPayment')
            ->whereIn('status', ['belum_dibayar', 'terlambat', 'menunggu_verifikasi'])
            ->orderBy('due_date')->get();

        return view('portal.pay', compact('payable'));
    }

    public function storePayment(Request $request, Invoice $invoice)
    {
        $this->authorize('pay', $invoice);

        $data = $request->validate([
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'method' => ['required', 'in:Transfer Bank,E-Wallet,QRIS'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $invoice, $data) {
            // Kunci baris tagihan agar tidak ada dua unggahan bersamaan.
            $locked = Invoice::lockForUpdate()->findOrFail($invoice->id);
            abort_unless($locked->isPayable(), 422, 'Tagihan ini tidak dapat dibayar.');

            Payment::create([
                'number' => 'PAY-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)),
                'invoice_id' => $locked->id,
                'user_id' => $request->user()->id,
                'paid_at' => $data['paid_at'],
                'amount' => $locked->amount,
                'method' => $data['method'],
                'proof_path' => $request->file('proof')->store('proofs', 'local'), // disk privat
                'status' => 'menunggu',
            ]);

            $locked->update(['status' => 'menunggu_verifikasi']);
        });

        return redirect()->route('tenant.invoices.show', $invoice)
            ->with('success', 'Bukti pembayaran terkirim. Mohon tunggu verifikasi dari pengelola.');
    }

    public function history(Request $request)
    {
        $payments = Payment::with('invoice')->where('user_id', $request->user()->id)
            ->latest()->paginate(10);

        return view('portal.history', compact('payments'));
    }

    private function ownInvoices(Request $request)
    {
        $userId = $request->user()->id;

        return Invoice::whereHas('lease', fn ($q) => $q->where('user_id', $userId));
    }
}
