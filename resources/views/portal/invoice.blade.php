@extends('layouts.app')
@section('title', 'Detail Tagihan')
@section('content')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3"><h5 class="mb-0">{{ $invoice->number }}</h5><x-status :value="$invoice->status" /></div>
                <dl class="row mb-0">
                    <dt class="col-5">Periode</dt><dd class="col-7">{{ $invoice->periodLabel() }}</dd>
                    <dt class="col-5">Kamar</dt><dd class="col-7">{{ $invoice->lease->room->number }}</dd>
                    <dt class="col-5">Nominal</dt><dd class="col-7 fw-bold">@rupiah($invoice->amount)</dd>
                    <dt class="col-5">Jatuh tempo</dt><dd class="col-7">{{ $invoice->due_date->format('d M Y') }}</dd>
                </dl>
            </div>
            <div class="card-footer bg-transparent"><a href="{{ route('tenant.invoices') }}" class="btn btn-light btn-sm">Kembali</a></div>
        </div>
    </div>
    <div class="col-lg-7">
        @can('pay', $invoice)
            @php $last = $invoice->payments->sortByDesc('id')->first(); @endphp
            @if ($last && $last->status === 'ditolak')
                <div class="alert alert-danger"><strong>Pembayaran sebelumnya ditolak.</strong><br>Alasan: {{ $last->note }}<br>Silakan unggah bukti pembayaran yang benar.</div>
            @endif
            <div class="card">
                <div class="card-header">Unggah bukti pembayaran</div>
                <div class="card-body">
                    <ol class="small text-muted ps-3">
                        <li>Transfer sebesar <strong>@rupiah($invoice->amount)</strong> ke rekening pengelola kos.</li>
                        <li>Unggah bukti transfer di bawah ini.</li>
                        <li>Pengelola akan memeriksa dan mengonfirmasi pembayaran Anda.</li>
                    </ol>
                    <form method="POST" action="{{ route('tenant.pay.store', $invoice) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6"><x-field name="paid_at" label="Tanggal transfer" type="date" :value="now()->toDateString()" :max="now()->toDateString()" required /></div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="method">Metode</label>
                                <select name="method" id="method" class="form-select">
                                    @foreach (['Transfer Bank', 'E-Wallet', 'QRIS'] as $m)<option @selected(old('method') === $m)>{{ $m }}</option>@endforeach
                                </select>
                            </div>
                        </div>
                        <x-field name="proof" label="Bukti transfer" type="file" accept=".jpg,.jpeg,.png,.pdf" data-preview="#preview" required hint="JPG, PNG, atau PDF. Maks. 2 MB." />
                        <img id="preview" class="thumb mb-3 d-none" alt="">
                        <button class="btn btn-primary"><i class="bi bi-upload me-1"></i>Kirim bukti pembayaran</button>
                    </form>
                </div>
            </div>
        @elseif ($invoice->status === 'menunggu_verifikasi')
            <div class="alert alert-info mb-3"><i class="bi bi-hourglass-split me-1"></i>Bukti pembayaran Anda sedang diperiksa pengelola.</div>
        @elseif ($invoice->status === 'lunas')
            <div class="alert alert-success mb-3"><i class="bi bi-check-circle me-1"></i>Tagihan ini sudah lunas. Terima kasih!</div>
        @endif

        @if ($invoice->payments->isNotEmpty())
        <div class="card mt-3">
            <div class="card-header">Riwayat pembayaran tagihan ini</div>
            <div class="table-responsive"><table class="table">
                <thead><tr><th>No.</th><th>Tanggal</th><th>Status</th><th>Catatan</th></tr></thead>
                <tbody>@foreach ($invoice->payments->sortByDesc('id') as $p)
                    <tr><td>{{ $p->number }}</td><td>{{ $p->paid_at->format('d M Y') }}</td><td><x-status :value="$p->status" /></td><td>{{ $p->note ?? '-' }}</td></tr>
                @endforeach</tbody>
            </table></div>
        </div>
        @endif
    </div>
</div>
@endsection
