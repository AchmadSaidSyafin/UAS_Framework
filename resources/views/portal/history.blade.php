@extends('layouts.app')
@section('title', 'Riwayat Pembayaran')
@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>No. Pembayaran</th><th>Invoice</th><th>Periode</th><th>Tanggal</th><th>Metode</th><th>Nominal</th><th>Status</th><th>Catatan</th><th></th></tr></thead>
            <tbody>
            @forelse ($payments as $p)
                <tr><td>{{ $p->number }}</td><td>{{ $p->invoice->number }}</td><td>{{ $p->invoice->periodLabel() }}</td>
                    <td>{{ $p->paid_at->format('d M Y') }}</td><td>{{ $p->method }}</td><td>@rupiah($p->amount)</td>
                    <td><x-status :value="$p->status" /></td><td>{{ $p->note ?? '-' }}</td>
                    <td><a href="{{ route('payments.proof', $p) }}" target="_blank" class="btn btn-sm btn-outline-primary">Bukti</a></td></tr>
            @empty
                <tr><td colspan="9"><x-empty icon="bi-clock-history" text="Belum ada riwayat pembayaran." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-transparent">{{ $payments->links() }}</div>
</div>
@endsection
