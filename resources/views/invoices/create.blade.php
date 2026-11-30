@extends('layouts.app')
@section('title', 'Tagihan Manual')
@section('content')
<div class="card" style="max-width:620px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('invoices.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="lease_id">Masa sewa aktif <span class="text-danger">*</span></label>
                <select name="lease_id" id="lease_id" class="form-select @error('lease_id') is-invalid @enderror" required>
                    <option value="">Pilih penghuni</option>
                    @foreach ($leases as $l)
                        <option value="{{ $l->id }}" @selected(old('lease_id') == $l->id)>{{ $l->user->name }} – Kamar {{ $l->room->number }}</option>
                    @endforeach
                </select>
                @error('lease_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="month">Bulan</label>
                    <select name="month" id="month" class="form-select">
                        @foreach (App\Support\Format::MONTHS as $n => $name)<option value="{{ $n }}" @selected(old('month', now()->month) == $n)>{{ $name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><x-field name="year" label="Tahun" type="number" :value="now()->year" required /></div>
            </div>
            <button class="btn btn-primary">Buat tagihan</button>
            <a href="{{ route('invoices.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
