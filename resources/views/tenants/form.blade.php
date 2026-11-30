@extends('layouts.app')
@section('title', $tenant->exists ? 'Edit Penghuni' : 'Tambah Penghuni')
@section('content')
<div class="card" style="max-width:880px">
    <div class="card-body p-4">
        <form method="POST" action="{{ $tenant->exists ? route('tenants.update', $tenant) : route('tenants.store') }}">
            @csrf @if ($tenant->exists) @method('PUT') @endif

            <h6 class="mb-3 text-success">Data penghuni</h6>
            <div class="row">
                <div class="col-md-6"><x-field name="name" label="Nama lengkap" :value="$tenant->name" required /></div>
                <div class="col-md-6"><x-field name="email" label="Email" type="email" :value="$tenant->email" required /></div>
                <div class="col-md-6"><x-field name="phone" label="Nomor telepon" :value="$tenant->phone" /></div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="gender">Jenis kelamin <span class="text-danger">*</span></label>
                    <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="">Pilih</option>
                        <option value="laki-laki" @selected(old('gender', $tenant->gender) === 'laki-laki')>Laki-laki</option>
                        <option value="perempuan" @selected(old('gender', $tenant->gender) === 'perempuan')>Perempuan</option>
                    </select>
                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="address">Alamat</label>
                <textarea name="address" id="address" rows="2" class="form-control">{{ old('address', $tenant->address) }}</textarea>
            </div>
            <x-field name="password" label="Kata sandi" type="password" :required="! $tenant->exists"
                     :hint="$tenant->exists ? 'Kosongkan jika tidak ingin mengganti.' : 'Minimal 8 karakter.'" />
            @if ($tenant->exists)
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $tenant->is_active))>
                    <label class="form-check-label" for="is_active">Akun aktif</label>
                </div>
            @else
                <hr>
                <h6 class="mb-3 text-success">Kamar & masa sewa</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="room_id">Kamar <span class="text-danger">*</span></label>
                        <select name="room_id" id="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                            <option value="">Pilih kamar</option>
                            @foreach ($rooms as $r)
                                <option value="{{ $r->id }}" data-price="{{ $r->price }}" @selected(old('room_id') == $r->id)>
                                    {{ $r->property->name }} – {{ $r->number }} ({{ $r->status }})
                                </option>
                            @endforeach
                        </select>
                        @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6"><x-field name="monthly_price" label="Harga sewa bulanan (Rp)" type="number" min="0" required /></div>
                    <div class="col-md-6"><x-field name="start_date" label="Tanggal mulai sewa" type="date" required /></div>
                    <div class="col-md-6"><x-field name="end_date" label="Tanggal berakhir sewa" type="date" required /></div>
                </div>
                <div class="form-text mb-3">Sistem menolak sewa jika kamar sudah memiliki masa sewa aktif yang bertabrakan.</div>
            @endif

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('tenants.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('room_id')?.addEventListener('change', function () {
    var price = this.selectedOptions[0]?.dataset.price;
    var f = document.getElementById('monthly_price');
    if (price && f && !f.value) f.value = price;
});
</script>
@endpush
