@extends('layouts.app')
@section('title', 'Masa Sewa')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="width:220px" placeholder="Cari penghuni / kamar…">
        <select name="status" class="form-select" style="width:160px" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (['aktif' => 'Aktif', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $v)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('leases.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Masa sewa baru</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Penghuni</th><th>Kamar</th><th>Mulai</th><th>Berakhir</th><th>Harga / bulan</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($leases as $l)
                <tr>
                    <td>{{ $l->user->name }}</td>
                    <td>{{ $l->room->property->name }} – {{ $l->room->number }}</td>
                    <td>{{ $l->start_date->format('d M Y') }}</td><td>{{ $l->end_date->format('d M Y') }}</td>
                    <td>@rupiah($l->monthly_price)</td><td><x-status :value="$l->status" /></td>
                    <td class="text-end"><a href="{{ route('leases.edit', $l) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="7"><x-empty icon="bi-file-earmark-text" text="Belum ada masa sewa." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-transparent">{{ $leases->links() }}</div>
</div>
@endsection
