<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with('user', 'invoice.lease.room')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('number', 'like', "%$s%")
                ->orWhereHas('invoice', fn ($i) => $i->where('number', 'like', "%$s%"))
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$s%"))))
            ->orderByRaw("FIELD(status, 'menunggu', 'ditolak', 'diterima')")
            ->latest()->paginate(10)->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $this->authorize('view', $payment);
        $payment->load('user', 'verifier', 'invoice.lease.room.property');

        return view('payments.show', compact('payment'));
    }

    public function approve(Request $request, Payment $payment)
    {
        $this->authorize('verify', $payment);

        $request->validate(['note' => ['nullable', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $payment) {
            $payment->update([
                'status' => 'diterima',
                'note' => $request->note,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
            $payment->invoice->update(['status' => 'lunas']);
        });

        return redirect()->route('payments.index')->with('success', 'Pembayaran diterima. Tagihan berstatus Lunas.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $this->authorize('verify', $payment);

        $data = $request->validate(['note' => ['required', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $payment, $data) {
            $payment->update([
                'status' => 'ditolak',
                'note' => $data['note'],
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            $invoice = $payment->invoice;
            $invoice->update(['status' => $invoice->baseStatus()]);
        });

        return redirect()->route('payments.index')->with('success', 'Pembayaran ditolak. Penghuni dapat mengunggah ulang bukti.');
    }

    /** Bukti transfer disimpan di disk privat dan hanya dapat dibuka oleh pihak berwenang. */
    public function proof(Payment $payment)
    {
        $this->authorize('view', $payment);

        abort_unless(Storage::disk('local')->exists($payment->proof_path), 404);

        return Storage::disk('local')->response($payment->proof_path);
    }
}
