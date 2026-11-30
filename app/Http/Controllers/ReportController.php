<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Invoice;
use App\Models\Payment;
use App\Support\Format;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        Invoice::markLate();
        [$month, $year] = $this->period($request);

        $invoiceBase = Invoice::where('month', $month)->where('year', $year);

        $payments = $this->paymentsQuery($request, $month, $year)->paginate(10)->withQueryString();

        $incomeByMonth = Payment::where('status', 'diterima')->whereYear('paid_at', $year)->get()
            ->groupBy(fn ($p) => $p->paid_at->month);

        $recap = collect(range(1, 12))->map(fn ($m) => [
            'month' => Format::month($m),
            'count' => ($incomeByMonth[$m] ?? collect())->count(),
            'total' => (int) ($incomeByMonth[$m] ?? collect())->sum('amount'),
        ]);

        return view('reports.index', [
            'month' => $month,
            'year' => $year,
            'payments' => $payments,
            'recap' => $recap,
            'monthlyIncome' => $this->paymentsQuery(new Request, $month, $year)->where('status', 'diterima')->sum('amount'),
            'paidTotal' => (clone $invoiceBase)->where('status', 'lunas')->sum('amount'),
            'paidCount' => (clone $invoiceBase)->where('status', 'lunas')->count(),
            'unpaidTotal' => (clone $invoiceBase)->whereIn('status', ['belum_dibayar', 'menunggu_verifikasi'])->sum('amount'),
            'lateTotal' => (clone $invoiceBase)->where('status', 'terlambat')->sum('amount'),
            'yearTotal' => $recap->sum('total'),
        ]);
    }

    public function export(Request $request)
    {
        [$month, $year] = $this->period($request);

        $rows = $this->paymentsQuery($request, $month, $year)->get()->map(fn (Payment $p) => [
            $p->number,
            $p->invoice->number,
            $p->user->name,
            $p->invoice->lease->room->number ?? '-',
            $p->invoice->periodLabel(),
            $p->paid_at->format('d/m/Y'),
            $p->method,
            (int) $p->amount,
            ucfirst($p->status),
        ])->all();

        return Excel::download(new ReportExport($rows), "laporan-keuangan-{$year}-".str_pad($month, 2, '0', STR_PAD_LEFT).'.xlsx');
    }

    private function period(Request $request): array
    {
        return [
            (int) ($request->input('month') ?: now()->month),
            (int) ($request->input('year') ?: now()->year),
        ];
    }

    private function paymentsQuery(Request $request, int $month, int $year)
    {
        return Payment::with('user', 'invoice.lease.room')
            ->whereMonth('paid_at', $month)->whereYear('paid_at', $year)
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('number', 'like', "%$s%")
                ->orWhereHas('invoice', fn ($i) => $i->where('number', 'like', "%$s%"))
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$s%"))))
            ->latest('paid_at');
    }
}
