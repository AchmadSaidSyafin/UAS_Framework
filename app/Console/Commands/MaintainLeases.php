<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Services\LeaseService;
use Illuminate\Console\Command;

class MaintainLeases extends Command
{
    protected $signature = 'kos:maintain';

    protected $description = 'Selesaikan masa sewa yang berakhir dan tandai tagihan terlambat';

    public function handle(LeaseService $leases): int
    {
        $this->info('Masa sewa diselesaikan: '.$leases->expireOverdue());
        $this->info('Tagihan ditandai terlambat: '.Invoice::markLate());

        return self::SUCCESS;
    }
}
