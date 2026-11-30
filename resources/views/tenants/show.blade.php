@extends('layouts.app')
@section('title', 'Detail Penghuni')
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="gs-avatar mb-3" style="width:56px;height:56px;font-size:1.4rem">{{ strtoupper(substr($tenant->name, 0, 1)) }}</div>
                <h5 class="mb-1">{{ $tenant->name }}</h5>
                <p class="text-muted mb-3">{{ $tenant->email }}</p>
                <dl class="row small mb-0">
                    <dt class="col-5">Telepon</dt><dd class="col-7">{{ $tenant->phone ?? '-' }}</dd>
                    <dt class="col-5">Jenis kelamin</dt><dd class="col-7">{{ ucfirst($tenant->gender ?? '-') }}</dd>
                    <dt class="col-5">Alamat</dt><dd class="col-7">{{ $tenant->address ?? '-' }}</dd>
                    <dt class="col-5">Akun</dt><dd class="col-7"><x-status :value="$tenant->is_active ? 'aktif' : 'dibatalkan'" /></dd>
                </dl>
            </div>
            <div class="card-footer bg-transparent"><a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-sm btn-outline-primary">Edit data</a></div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">Riwayat masa sewa
                <a href="{{ route('leases.create') }}" class="btn btn-sm btn-primary">Sewa baru</a></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Kamar</th><th>Mulai</th><th>Berakhir</th><th>Harga</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($leases as $l)
                        <tr><td>{{ $l->room->property->name }} – {{ $l->room->number }}</td>
                            <td>{{ $l->start_date->format('d M Y') }}</td><td>{{ $l->end_date->format('d M Y') }}</td>
                            <td>@rupiah($l->monthly_price)</td><td><x-status :value="$l->status" /></td>
                            <td><a href="{{ route('leases.edit', $l) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a></td></tr>
                    @empty
                        <tr><td colspan="6"><x-empty icon="bi-file-earmark-text" text="Belum ada masa sewa." /></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
