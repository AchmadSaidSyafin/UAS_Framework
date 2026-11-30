<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Lease;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class InvoiceService
{
    public const DUE_DAY = 10;

    /** Buat tagihan untuk semua masa sewa aktif pada bulan tertentu. Mengembalikan jumlah tagihan baru. */
    public function generateForMonth(int $month, int $year): int
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $created = 0;

        Lease::aktif()
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->get()
            ->each(function (Lease $lease) use ($month, $year, &$created) {
                if ($this->firstOrCreateFor($lease, $month, $year)->wasRecentlyCreated) {
                    $created++;
                }
            });

        Invoice::markLate();

        return $created;
    }

    /** Aman terhadap duplikasi: kombinasi lease + bulan + tahun bersifat unik (aplikasi & database). */
    public function firstOrCreateFor(Lease $lease, int $month, int $year): Invoice
    {
        $due = Carbon::create($year, $month, self::DUE_DAY);

        $invoice = Invoice::firstOrCreate(
            ['lease_id' => $lease->id, 'month' => $month, 'year' => $year],
            [
                'number' => sprintf('INV-%d%02d-%05d', $year, $month, $lease->id),
                'amount' => $lease->monthly_price,
                'issued_at' => Carbon::today(),
                'due_date' => $due,
                'status' => $due->lt(Carbon::today()) ? 'terlambat' : 'belum_dibayar',
            ]
        );

        return $invoice;
    }

    /** Pembuatan manual: menolak bila tagihan bulan tersebut sudah ada. */
    public function createManual(Lease $lease, int $month, int $year): Invoice
    {
        $invoice = $this->firstOrCreateFor($lease, $month, $year);

        if (! $invoice->wasRecentlyCreated) {
            throw ValidationException::withMessages([
                'lease_id' => 'Tagihan untuk masa sewa dan bulan tersebut sudah ada.',
            ]);
        }

        return $invoice;
    }
}
