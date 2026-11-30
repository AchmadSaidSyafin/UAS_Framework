@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><x-stat icon="bi-buildings" label="Total properti" :value="$totalProperties" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-door-open" label="Total kamar" :value="$totalRooms" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-door-closed" label="Kamar terisi" :value="$occupied" color="red" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-door-open-fill" label="Kamar kosong" :value="$vacant" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-people" label="Penghuni aktif" :value="$activeTenants" color="blue" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-receipt" label="Tagihan bulan ini" :value="App\Support\Format::rupiah($billedThisMonth)" color="blue" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-cash-stack" label="Pembayaran diterima bulan ini" :value="App\Support\Format::rupiah($receivedThisMonth)" /></div>
    <div class="col-6 col-xl-3"><x-stat icon="bi-exclamation-circle" label="Tagihan belum dibayar" :value="App\Support\Format::rupiah($unpaidTotal)" color="amber" /></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">Pemasukan bulanan {{ now()->year }}</div>
            <div class="card-body"><canvas id="incomeChart" height="110"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">Mendekati jatuh tempo</div>
            <div class="list-group list-group-flush">
                @forelse ($dueSoon as $inv)
                    <a href="{{ route('invoices.show', $inv) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $inv->lease->user->name }}</strong><x-status :value="$inv->status" />
                        </div>
                        <small class="text-muted">Kamar {{ $inv->lease->room->number }} · jatuh tempo {{ $inv->due_date->format('d M Y') }} · @rupiah($inv->amount)</small>
                    </a>
                @empty
                    <x-empty icon="bi-calendar-check" text="Tidak ada tagihan mendekati jatuh tempo." />
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">Pembayaran terbaru
                <a class="btn btn-sm btn-outline-primary" href="{{ route('payments.index') }}">Lihat semua</a></div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>No. Pembayaran</th><th>Penghuni</th><th>Invoice</th><th>Tanggal</th><th>Nominal</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($recentPayments as $p)
                        <tr>
                            <td><a href="{{ route('payments.show', $p) }}">{{ $p->number }}</a></td>
                            <td>{{ $p->user->name }}</td><td>{{ $p->invoice->number }}</td>
                            <td>{{ $p->paid_at->format('d M Y') }}</td><td>@rupiah($p->amount)</td>
                            <td><x-status :value="$p->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty text="Belum ada pembayaran." /></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('incomeChart'), {
    type: 'bar',
    data: { labels: @json($chartLabels), datasets: [{ label: 'Pemasukan (Rp)', data: @json($chartValues), backgroundColor: '#16A34A', borderRadius: 6 }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } } } }
});
</script>
@endpush
