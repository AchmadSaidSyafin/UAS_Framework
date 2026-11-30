@extends('layouts.app')
@section('title', auth()->user()->isPenghuni() ? 'Profil' : 'Pengaturan Akun')
@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Data diri</div>
            <div class="card-body">
                <form method="POST" action="{{ route('account.update') }}">
                    @csrf @method('PUT')
                    <div class="row">
                        <div class="col-md-6"><x-field name="name" label="Nama lengkap" :value="$user->name" required /></div>
                        <div class="col-md-6"><x-field name="email" label="Email" type="email" :value="$user->email" required /></div>
                        <div class="col-md-6"><x-field name="phone" label="Nomor telepon" :value="$user->phone" /></div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="gender">Jenis kelamin</label>
                            <select name="gender" id="gender" class="form-select">
                                <option value="">Pilih</option>
                                <option value="laki-laki" @selected(old('gender', $user->gender) === 'laki-laki')>Laki-laki</option>
                                <option value="perempuan" @selected(old('gender', $user->gender) === 'perempuan')>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="address">Alamat</label>
                        <textarea name="address" id="address" rows="2" class="form-control">{{ old('address', $user->address) }}</textarea>
                    </div>
                    <button class="btn btn-primary">Simpan perubahan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Ganti kata sandi</div>
            <div class="card-body">
                <form method="POST" action="{{ route('account.password') }}">
                    @csrf @method('PUT')
                    <x-field name="current_password" label="Kata sandi saat ini" type="password" required />
                    <x-field name="password" label="Kata sandi baru" type="password" required hint="Minimal 8 karakter." />
                    <x-field name="password_confirmation" label="Ulangi kata sandi baru" type="password" required />
                    <button class="btn btn-primary">Ganti kata sandi</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
