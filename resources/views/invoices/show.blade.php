@extends('layouts.app')
@section('title', 'Detail Tagihan')
@section('content')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3"><h5 class="mb-0">{{ $invoice->number }}</h5><x-status :value="$invoice->status" /></div>
                <dl class="row mb-0">
                    <dt class="col-5">Penghuni</dt><dd class="col-7">{{ $invoice->lease->user->name }}</dd>
                    <dt class="col-5">Kamar</dt><dd class="col-7">{{ $invoice->lease->room->property->name }} – {{ $invoice->lease->room->number }}</dd>
                    <dt class="col-5">Periode</dt><dd class="col-7">{{ $invoice->periodLabel() }}</dd>
                    <dt class="col-5">Nominal</dt><dd class="col-7 fw-bold">@rupiah($invoice->amount)</dd>
                    <dt class="col-5">Dibuat</dt><dd class="col-7">{{ $invoice->issued_at->format('d M Y') }}</dd>
                    <dt class="col-5">Jatuh tempo</dt><dd class="col-7">{{ $invoice->due_date->format('d M Y') }}</dd>
                </dl>
            </div>
            <div class="card-footer bg-transparent d-flex gap-2">
                <a href="{{ route('invoices.index') }}" class="btn btn-light btn-sm">Kembali</a>
                @if ($invoice->payments->isEmpty())
                    <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" data-confirm="Hapus tagihan ini?">
                        @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus tagihan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Riwayat pembayaran tagihan ini</div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>No.</th><th>Tanggal</th><th>Nominal</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($invoice->payments as $p)
                        <tr><td>{{ $p->number }}</td><td>{{ $p->paid_at->format('d M Y') }}</td><td>@rupiah($p->amount)</td>
                            <td><x-status :value="$p->status" /></td>
                            <td><a href="{{ route('payments.show', $p) }}" class="btn btn-sm btn-outline-primary">Buka</a></td></tr>
                    @empty
                        <tr><td colspan="5"><x-empty icon="bi-cash-coin" text="Belum ada pembayaran." /></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
