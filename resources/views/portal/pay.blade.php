@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<p class="text-muted">Pilih tagihan yang ingin Anda bayar, lalu unggah bukti transfer.</p>
<div class="row g-3">
    @forelse ($payable as $i)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between"><h6>{{ $i->periodLabel() }}</h6><x-status :value="$i->status" /></div>
                    <div class="fs-4 fw-bold mb-1">@rupiah($i->amount)</div>
                    <div class="text-muted small mb-3">Kamar {{ $i->lease->room->number }} · jatuh tempo {{ $i->due_date->format('d M Y') }}</div>
                    @if ($i->status === 'menunggu_verifikasi')
                        <button class="btn btn-light w-100" disabled>Menunggu verifikasi</button>
                    @else
                        <a href="{{ route('tenant.invoices.show', $i) }}" class="btn btn-primary w-100"><i class="bi bi-upload me-1"></i>Bayar & unggah bukti</a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><x-empty icon="bi-check2-circle" text="Tidak ada tagihan yang perlu dibayar." /></div></div>
    @endforelse
</div>
@endsection
