@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran')
@section('content')
@php $isPdf = str_ends_with(strtolower($payment->proof_path), '.pdf'); @endphp
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3"><h5 class="mb-0">{{ $payment->number }}</h5><x-status :value="$payment->status" /></div>
                <dl class="row mb-0">
                    <dt class="col-5">Penghuni</dt><dd class="col-7">{{ $payment->user->name }}</dd>
                    <dt class="col-5">Invoice</dt><dd class="col-7"><a href="{{ route('invoices.show', $payment->invoice) }}">{{ $payment->invoice->number }}</a></dd>
                    <dt class="col-5">Kamar</dt><dd class="col-7">{{ $payment->invoice->lease->room->number }}</dd>
                    <dt class="col-5">Periode</dt><dd class="col-7">{{ $payment->invoice->periodLabel() }}</dd>
                    <dt class="col-5">Tanggal bayar</dt><dd class="col-7">{{ $payment->paid_at->format('d M Y') }}</dd>
                    <dt class="col-5">Metode</dt><dd class="col-7">{{ $payment->method }}</dd>
                    <dt class="col-5">Nominal</dt><dd class="col-7 fw-bold">@rupiah($payment->amount)</dd>
                    @if ($payment->verifier)
                        <dt class="col-5">Diperiksa oleh</dt><dd class="col-7">{{ $payment->verifier->name }}<br><small class="text-muted">{{ $payment->verified_at?->format('d M Y H:i') }}</small></dd>
                    @endif
                    @if ($payment->note)<dt class="col-5">Catatan</dt><dd class="col-7">{{ $payment->note }}</dd>@endif
                </dl>
            </div>
        </div>

        @can('verify', $payment)
        <div class="card">
            <div class="card-header">Keputusan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('payments.approve', $payment) }}" class="mb-3">
                    @csrf
                    <button class="btn btn-primary w-100"><i class="bi bi-check-circle me-1"></i>Terima pembayaran</button>
                </form>
                <form method="POST" action="{{ route('payments.reject', $payment) }}" data-confirm="Tolak pembayaran ini?">
                    @csrf
                    <label class="form-label" for="note">Alasan penolakan <span class="text-danger">*</span></label>
                    <textarea name="note" id="note" rows="2" class="form-control mb-2 @error('note') is-invalid @enderror" placeholder="Contoh: nominal tidak sesuai / gambar buram">{{ old('note') }}</textarea>
                    @error('note')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
                    <button class="btn btn-outline-danger w-100"><i class="bi bi-x-circle me-1"></i>Tolak pembayaran</button>
                </form>
            </div>
        </div>
        @endcan
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">Bukti transfer</div>
            <div class="card-body text-center">
                @if ($isPdf)
                    <iframe src="{{ route('payments.proof', $payment) }}" style="width:100%;height:560px;border:0"></iframe>
                @else
                    <img src="{{ route('payments.proof', $payment) }}" class="img-fluid rounded" alt="Bukti transfer">
                @endif
            </div>
            <div class="card-footer bg-transparent"><a href="{{ route('payments.index') }}" class="btn btn-light btn-sm">Kembali</a></div>
        </div>
    </div>
</div>
@endsection
