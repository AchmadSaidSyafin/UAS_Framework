<?php

namespace App\Console\Commands;

use App\Services\InvoiceService;
use Illuminate\Console\Command;

class GenerateInvoices extends Command
{
    protected $signature = 'invoices:generate {--month=} {--year=}';

    protected $description = 'Buat tagihan bulanan otomatis untuk semua masa sewa aktif';

    public function handle(InvoiceService $service): int
    {
        $month = (int) ($this->option('month') ?: now()->month);
        $year = (int) ($this->option('year') ?: now()->year);

        $count = $service->generateForMonth($month, $year);
        $this->info("Tagihan baru dibuat: {$count} (periode {$month}/{$year})");

        return self::SUCCESS;
    }
}
