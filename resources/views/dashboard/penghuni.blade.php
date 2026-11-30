@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="card mb-3" style="background:var(--gs-dark);color:#fff;border:0">
    <div class="card-body p-4">
        <h4 class="mb-1">Halo, {{ auth()->user()->name }}</h4>
        <div style="color:#bbf7d0">
            @if ($lease) Kamar {{ $lease->room->number }} · {{ $lease->room->property->name }}
            @else Akun Anda belum dikaitkan dengan kamar. Hubungi pengelola. @endif
        </div>
    </div>
</div>

@if ($lease)
<div class="row g-3 mb-3">
    <div class="col-md-6 col-xl-3"><x-stat icon="bi-door-open" :label="'Kamar ('.$lease->room->type.')'" :value="$lease->room->number" /></div>
    <div class="col-md-6 col-xl-3"><x-stat icon="bi-cash-coin" label="Harga sewa bulanan" :value="App\Support\Format::rupiah($lease->monthly_price)" color="blue" /></div>
    <div class="col-md-6 col-xl-3">
        <x-stat icon="bi-receipt" label="Tagihan bulan ini" :value="$currentInvoice ? App\Support\Format::rupiah($currentInvoice->amount) : 'Belum ada'" color="amber" />
    </div>
    <div class="col-md-6 col-xl-3">
        <x-stat icon="bi-calendar-event" label="Jatuh tempo" :value="($nextUnpaid ?? $currentInvoice)?->due_date->format('d M Y') ?? '-'" color="red" />
    </div>
</div>

<div class="card mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <div class="text-muted small">Status pembayaran bulan ini</div>
            @if ($currentInvoice) <x-status :value="$currentInvoice->status" /> @else <span class="text-muted">Tagihan belum dibuat</span> @endif
        </div>
        @if ($nextUnpaid)
            <a href="{{ route('tenant.invoices.show', $nextUnpaid) }}" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Bayar tagihan {{ $nextUnpaid->periodLabel() }}</a>
        @endif
    </div>
</div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between">Riwayat pembayaran
        <a href="{{ route('tenant.history') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>No. Pembayaran</th><th>Periode</th><th>Tanggal</th><th>Nominal</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($history as $p)
                <tr><td>{{ $p->number }}</td><td>{{ $p->invoice->periodLabel() }}</td><td>{{ $p->paid_at->format('d M Y') }}</td>
                    <td>@rupiah($p->amount)</td><td><x-status :value="$p->status" /></td></tr>
            @empty
                <tr><td colspan="5"><x-empty icon="bi-clock-history" text="Belum ada riwayat pembayaran." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
