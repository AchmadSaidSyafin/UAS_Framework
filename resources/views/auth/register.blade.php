<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar – GreenStay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/greenstay.css') }}" rel="stylesheet">
</head>
<body>
<div class="auth-wrap">
    <div class="auth-side">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="gs-brand-icon" style="background:rgba(255,255,255,.18)"><i class="bi bi-house-heart-fill"></i></span>
            <span class="fs-4 fw-bold">GreenStay</span>
        </div>
        <h2>Daftar sebagai penghuni dan bayar sewa dengan mudah.</h2>
        <p class="mt-3 mb-0" style="color:#bbf7d0;max-width:44ch">Setelah mendaftar, pengelola akan mengaitkan akun Anda dengan kamar yang Anda tempati.</p>
    </div>
    <div class="auth-form">
        <div>
            <h3 class="fw-bold mb-1">Buat akun</h3>
            <p class="text-muted mb-4">Akun baru terdaftar sebagai Penghuni.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <x-field name="name" label="Nama lengkap" required />
                <x-field name="email" label="Email" type="email" required />
                <div class="row">
                    <div class="col-md-6"><x-field name="phone" label="Nomor telepon" /></div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="gender">Jenis kelamin</label>
                        <select name="gender" id="gender" class="form-select">
                            <option value="">Pilih</option>
                            <option value="laki-laki" @selected(old('gender') === 'laki-laki')>Laki-laki</option>
                            <option value="perempuan" @selected(old('gender') === 'perempuan')>Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="address">Alamat</label>
                    <textarea name="address" id="address" rows="2" class="form-control">{{ old('address') }}</textarea>
                </div>
                <x-field name="password" label="Kata sandi" type="password" required hint="Minimal 8 karakter." />
                <x-field name="password_confirmation" label="Ulangi kata sandi" type="password" required />
                <button class="btn btn-primary w-100 py-2" type="submit">Daftar</button>
            </form>

            <p class="text-center text-muted mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </div>
</div>
</body>
</html>
