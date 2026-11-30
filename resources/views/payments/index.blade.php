@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="width:240px" placeholder="Cari penghuni / nomor…">
    <select name="status" class="form-select" style="width:200px" onchange="this.form.submit()">
        <option value="">Semua status</option>
        <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu Verifikasi</option>
        <option value="diterima" @selected(request('status') === 'diterima')>Diterima</option>
        <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
    </select>
    <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>No. Pembayaran</th><th>Invoice</th><th>Penghuni</th><th>Tanggal</th><th>Metode</th><th>Nominal</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($payments as $p)
                <tr>
                    <td>{{ $p->number }}</td><td>{{ $p->invoice->number }}</td><td>{{ $p->user->name }}</td>
                    <td>{{ $p->paid_at->format('d M Y') }}</td><td>{{ $p->method }}</td><td>@rupiah($p->amount)</td>
                    <td><x-status :value="$p->status" /></td>
                    <td class="text-end"><a href="{{ route('payments.show', $p) }}" class="btn btn-sm btn-outline-primary">{{ $p->status === 'menunggu' ? 'Periksa' : 'Detail' }}</a></td>
                </tr>
            @empty
                <tr><td colspan="8"><x-empty icon="bi-cash-coin" text="Belum ada pembayaran." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-transparent">{{ $payments->links() }}</div>
</div>
@endsection
