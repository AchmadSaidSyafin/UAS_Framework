@extends('layouts.app')
@section('title', 'Informasi Kamar')
@section('content')
@if ($lease)
    @php $room = $lease->room; @endphp
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card">
                @if ($room->photo)<img src="{{ asset('storage/'.$room->photo) }}" class="thumb-lg" style="height:240px" alt="Kamar {{ $room->number }}">
                @else<div class="thumb-lg placeholder-img" style="height:240px"><i class="bi bi-door-open"></i></div>@endif
                <div class="card-body">
                    <h5 class="mb-0">Kamar {{ $room->number }}</h5>
                    <div class="text-muted">{{ $room->property->name }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header">Rincian kamar & sewa</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $room->property->address }}</dd>
                        <dt class="col-sm-4">Tipe</dt><dd class="col-sm-8">{{ $room->type }}</dd>
                        <dt class="col-sm-4">Ukuran</dt><dd class="col-sm-8">{{ $room->size ?? '-' }}</dd>
                        <dt class="col-sm-4">Harga sewa</dt><dd class="col-sm-8 fw-bold">@rupiah($lease->monthly_price) / bulan</dd>
                        <dt class="col-sm-4">Masa sewa</dt><dd class="col-sm-8">{{ $lease->start_date->format('d M Y') }} – {{ $lease->end_date->format('d M Y') }}</dd>
                        <dt class="col-sm-4">Deskripsi</dt><dd class="col-sm-8">{{ $room->description ?? '-' }}</dd>
                    </dl>
                </div>
            </div>
            <div class="card">
                <div class="card-header">Fasilitas kamar</div>
                <div class="card-body">
                    @forelse ($room->amenities as $a)<span class="amenity-chip me-1 mb-1"><i class="bi {{ $a->icon }}"></i>{{ $a->name }}</span>
                    @empty<span class="text-muted">Belum ada fasilitas yang dicatat.</span>@endforelse
                </div>
            </div>
        </div>
    </div>
@else
    <div class="card"><x-empty icon="bi-door-closed" text="Anda belum memiliki masa sewa aktif. Hubungi pengelola untuk dikaitkan dengan kamar." /></div>
@endif

@if ($past->isNotEmpty())
<div class="card mt-3">
    <div class="card-header">Riwayat masa sewa</div>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Kamar</th><th>Mulai</th><th>Berakhir</th><th>Status</th></tr></thead>
        <tbody>@foreach ($past as $l)
            <tr><td>{{ $l->room->property->name }} – {{ $l->room->number }}</td><td>{{ $l->start_date->format('d M Y') }}</td>
                <td>{{ $l->end_date->format('d M Y') }}</td><td><x-status :value="$l->status" /></td></tr>
        @endforeach</tbody>
    </table></div>
</div>
@endif
@endsection
