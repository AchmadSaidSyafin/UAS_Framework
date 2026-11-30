@extends('layouts.app')
@section('title', $staff->exists ? 'Edit Pengelola' : 'Tambah Pengelola')
@section('content')
<div class="card" style="max-width:720px">
    <div class="card-body p-4">
        <form method="POST" action="{{ $staff->exists ? route('staff.update', $staff) : route('staff.store') }}">
            @csrf @if ($staff->exists) @method('PUT') @endif
            <div class="row">
                <div class="col-md-6"><x-field name="name" label="Nama lengkap" :value="$staff->name" required /></div>
                <div class="col-md-6"><x-field name="email" label="Email" type="email" :value="$staff->email" required /></div>
                <div class="col-md-6"><x-field name="phone" label="Nomor telepon" :value="$staff->phone" /></div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="gender">Jenis kelamin</label>
                    <select name="gender" id="gender" class="form-select">
                        <option value="">Pilih</option>
                        <option value="laki-laki" @selected(old('gender', $staff->gender) === 'laki-laki')>Laki-laki</option>
                        <option value="perempuan" @selected(old('gender', $staff->gender) === 'perempuan')>Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="address">Alamat</label>
                <textarea name="address" id="address" rows="2" class="form-control">{{ old('address', $staff->address) }}</textarea>
            </div>
            <x-field name="password" label="Kata sandi" type="password" :required="! $staff->exists"
                     :hint="$staff->exists ? 'Kosongkan jika tidak ingin mengganti.' : 'Minimal 8 karakter.'" />
            @if ($staff->exists)
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $staff->is_active))>
                    <label class="form-check-label" for="is_active">Akun aktif</label>
                </div>
            @endif
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('staff.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection
