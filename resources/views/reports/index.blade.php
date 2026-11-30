@extends('layouts.app')
@section('title', 'Laporan Keuangan')
@section('content')
<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <select name="month" class="form-select" style="width:150px">
        @foreach (App\Support\Format::MONTHS as $n => $name)<option value="{{ $n }}" @selected($month == $n)>{{ $name }}</option>@endforeach
    </select>
    <input type="number" name="year" value="{{ $year }}" class="form-control" style="width:100px">
    <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="width:220px" placeholder="Cari penghuni / nomor…">
    <button class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Terapkan</button>
    <a class="btn btn-outline-primary ms-auto" href="{{ route('reports.export', request()->query()) }}"><i class="bi bi-file-earmark-excel me-1"></i>Ekspor Excel</a>
</form>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><x-stat icon="bi-cash-stack" :label="'Pemasukan '.App\Support\Format::month($month).' '.$year" :value="App\Support\Format::rupiah($monthlyIncome)" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-check2-circle" :label="'Tagihan lunas ('.$paidCount.')'" :value="App\Support\Format::rupiah($paidTotal)" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-hourglass-split" label="Belum dibayar / diverifikasi" :value="App\Support\Format::rupiah($unpaidTotal)" color="amber" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-exclamation-triangle" label="Tagihan terlambat" :value="App\Support\Format::rupiah($lateTotal)" color="red" /></div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">Riwayat pembayaran – {{ App\Support\Format::month($month) }} {{ $year }}</div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>No.</th><th>Penghuni</th><th>Kamar</th><th>Periode</th><th>Tanggal</th><th>Nominal</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($payments as $p)
                        <tr><td>{{ $p->number }}</td><td>{{ $p->user->name }}</td><td>{{ $p->invoice->lease->room->number }}</td>
                            <td>{{ $p->invoice->periodLabel() }}</td><td>{{ $p->paid_at->format('d M Y') }}</td>
                            <td>@rupiah($p->amount)</td><td><x-status :value="$p->status" /></td></tr>
                    @empty
                        <tr><td colspan="7"><x-empty icon="bi-graph-up" text="Tidak ada transaksi pada periode ini." /></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-transparent">{{ $payments->links() }}</div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">Rekap pemasukan {{ $year }}</div>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>Bulan</th><th class="text-end">Transaksi</th><th class="text-end">Pemasukan</th></tr></thead>
                    <tbody>
                    @foreach ($recap as $r)
                        <tr><td>{{ $r['month'] }}</td><td class="text-end">{{ $r['count'] }}</td><td class="text-end">@rupiah($r['total'])</td></tr>
                    @endforeach
                    </tbody>
                    <tfoot><tr class="fw-bold"><td colspan="2">Total {{ $year }}</td><td class="text-end">@rupiah($yearTotal)</td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
