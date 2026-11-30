@extends('layouts.app')
@section('title', $property->exists ? 'Edit Properti' : 'Tambah Properti')
@section('content')
<div class="card" style="max-width:820px">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $property->exists ? route('properties.update', $property) : route('properties.store') }}">
            @csrf @if ($property->exists) @method('PUT') @endif

            <x-field name="name" label="Nama properti" :value="$property->name" required />
            <div class="mb-3">
                <label class="form-label" for="address">Alamat <span class="text-danger">*</span></label>
                <textarea name="address" id="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $property->address) }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $property->description) }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6"><x-field name="phone" label="Nomor kontak" :value="$property->phone" /></div>
                <div class="col-md-6">
                    <x-field name="photo" label="Foto properti" type="file" accept="image/*" data-preview="#preview" hint="JPG/PNG/WEBP, maks. 2 MB." />
                </div>
            </div>
            <img id="preview" class="thumb mb-3 {{ $property->photo ? '' : 'd-none' }}" src="{{ $property->photo ? asset('storage/'.$property->photo) : '' }}" alt="">
            <div class="mb-4">
                <label class="form-label" for="extra_info">Informasi tambahan</label>
                <textarea name="extra_info" id="extra_info" rows="2" class="form-control">{{ old('extra_info', $property->extra_info) }}</textarea>
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('properties.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
