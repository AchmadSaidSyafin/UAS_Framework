@extends('layouts.app')
@section('title', 'Tagihan')
@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="POST" action="{{ route('invoices.generate') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-auto">
                <label class="form-label mb-1">Buat tagihan otomatis untuk</label>
                <select name="month" class="form-select">
                    @foreach (App\Support\Format::MONTHS as $n => $name)<option value="{{ $n }}" @selected($n == now()->month)>{{ $name }}</option>@endforeach
                </select>
            </div>
            <div class="col-auto"><input type="number" name="year" value="{{ now()->year }}" class="form-control" style="width:100px"></div>
            <div class="col-auto"><button class="btn btn-primary"><i class="bi bi-magic me-1"></i>Buat tagihan</button></div>
            <div class="col-auto ms-auto"><a href="{{ route('invoices.create') }}" class="btn btn-outline-primary">Tagihan manual</a></div>
            <div class="col-12 form-text">Tagihan dibuat untuk semua masa sewa aktif; yang sudah ada tidak akan dibuat ganda. Terjadwal otomatis tiap tanggal 1.</div>
        </form>
    </div>
</div>
<livewire:invoice-table />
@endsection
