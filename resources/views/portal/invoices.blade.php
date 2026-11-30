@extends('layouts.app')
@section('title', 'Tagihan Saya')
@section('content')
<form method="GET" class="mb-3">
    <select name="status" class="form-select" style="width:210px" onchange="this.form.submit()">
        <option value="">Semua status</option>
        @foreach (['belum_dibayar' => 'Belum Dibayar', 'menunggu_verifikasi' => 'Menunggu Verifikasi', 'lunas' => 'Lunas', 'terlambat' => 'Terlambat'] as $k => $v)
            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
        @endforeach
    </select>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>No. Invoice</th><th>Periode</th><th>Kamar</th><th>Nominal</th><th>Jatuh tempo</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($invoices as $i)
                <tr><td>{{ $i->number }}</td><td>{{ $i->periodLabel() }}</td><td>{{ $i->lease->room->number }}</td>
                    <td>@rupiah($i->amount)</td><td>{{ $i->due_date->format('d M Y') }}</td><td><x-status :value="$i->status" /></td>
                    <td class="text-end"><a href="{{ route('tenant.invoices.show', $i) }}" class="btn btn-sm btn-outline-primary">{{ $i->isPayable() ? 'Bayar' : 'Detail' }}</a></td></tr>
            @empty
                <tr><td colspan="7"><x-empty icon="bi-receipt" text="Belum ada tagihan." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-transparent">{{ $invoices->links() }}</div>
</div>
@endsection
