@extends('layouts.app')
@section('title', $room->exists ? 'Edit Kamar' : 'Tambah Kamar')
@section('content')
<div class="card" style="max-width:880px">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $room->exists ? route('rooms.update', $room) : route('rooms.store') }}">
            @csrf @if ($room->exists) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="property_id">Properti <span class="text-danger">*</span></label>
                    <select name="property_id" id="property_id" class="form-select @error('property_id') is-invalid @enderror" required>
                        <option value="">Pilih properti</option>
                        @foreach ($properties as $p)
                            <option value="{{ $p->id }}" @selected(old('property_id', $room->property_id) == $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                    @error('property_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3"><x-field name="number" label="Nomor kamar" :value="$room->number" required /></div>
                <div class="col-md-3"><x-field name="type" label="Tipe kamar" :value="$room->type" required placeholder="Standar / Deluxe" /></div>
            </div>
            <div class="row">
                <div class="col-md-4"><x-field name="price" label="Harga sewa bulanan (Rp)" type="number" min="0" :value="$room->price" required /></div>
                <div class="col-md-4"><x-field name="capacity" label="Kapasitas (orang)" type="number" min="1" :value="$room->capacity ?? 1" required /></div>
                <div class="col-md-4"><x-field name="size" label="Ukuran kamar" :value="$room->size" placeholder="3x4 m" /></div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $room->description) }}</textarea>
            </div>
            <x-field name="photo" label="Foto kamar" type="file" accept="image/*" data-preview="#preview" hint="JPG/PNG/WEBP, maks. 2 MB." />
            <img id="preview" class="thumb mb-3 {{ $room->photo ? '' : 'd-none' }}" src="{{ $room->photo ? asset('storage/'.$room->photo) : '' }}" alt="">

            <div class="mb-4">
                <label class="form-label">Fasilitas</label>
                <div class="row">
                    @php $chosen = old('amenities', $selected); @endphp
                    @foreach ($amenities as $a)
                        <div class="col-6 col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="amenities[]" value="{{ $a->id }}" id="am{{ $a->id }}" @checked(in_array($a->id, (array) $chosen))>
                                <label class="form-check-label" for="am{{ $a->id }}"><i class="bi {{ $a->icon }} me-1"></i>{{ $a->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if ($room->exists)<div class="form-text mt-2">Status kamar (Kosong/Terisi) diatur otomatis dari masa sewa.</div>@endif
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('rooms.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
