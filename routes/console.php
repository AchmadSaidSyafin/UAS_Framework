<?php

use Illuminate\Support\Facades\Schedule;

// Tagihan otomatis tiap tanggal 1 pukul 00:05
Schedule::command('invoices:generate')->monthlyOn(1, '00:05');

// Perawatan harian: akhiri masa sewa & tandai tagihan terlambat
Schedule::command('kos:maintain')->dailyAt('00:10');
