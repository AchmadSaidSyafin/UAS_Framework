@extends('layouts.app')
@section('title', 'Dashboard Pengelola')
@section('content')
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-4"><x-stat icon="bi-door-open" label="Total kamar" :value="$totalRooms" /></div>
    <div class="col-6 col-xl-4"><x-stat icon="bi-door-closed" label="Kamar terisi" :value="$occupied" color="red" /></div>
    <div class="col-6 col-xl-4"><x-stat icon="bi-door-open-fill" label="Kamar kosong" :value="$vacant" /></div>
    <div class="col-6 col-xl-4"><x-stat icon="bi-people" label="Total penghuni" :value="$totalTenants" color="blue" /></div>
    <div class="col-6 col-xl-4"><x-stat icon="bi-receipt" label="Tagihan belum dibayar" :value="$unpaidInvoices" color="amber" /></div>
    <div class="col-6 col-xl-4"><x-stat icon="bi-hourglass-split" label="Pembayaran menunggu verifikasi" :value="$pendingPayments" color="amber" /></div>
</div>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Menunggu verifikasi</div>
            <div class="list-group list-group-flush">
                @forelse ($pending as $p)
                    <a href="{{ route('payments.show', $p) }}" class="list-group-item list-group-item-action d-flex justify-content-between">
                        <span><strong>{{ $p->user->name }}</strong><br><small class="text-muted">{{ $p->invoice->number }} · @rupiah($p->amount)</small></span>
                        <span class="text-primary align-self-center">Periksa</span>
                    </a>
                @empty
                    <x-empty icon="bi-check2-all" text="Tidak ada pembayaran yang perlu diperiksa." />
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Penghuni terbaru</div>
            <div class="list-group list-group-flush">
                @forelse ($latestTenants as $t)
                    <a href="{{ route('tenants.show', $t) }}" class="list-group-item list-group-item-action">
                        <strong>{{ $t->name }}</strong><br>
                        <small class="text-muted">
                            @if ($t->activeLease) Kamar {{ $t->activeLease->room->number }} · {{ $t->activeLease->room->property->name }}
                            @else Belum memiliki kamar @endif
                        </small>
                    </a>
                @empty
                    <x-empty icon="bi-people" text="Belum ada penghuni." />
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
