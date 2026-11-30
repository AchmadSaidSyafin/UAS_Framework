<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk – GreenStay</title>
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
        <h2>Kelola kos, penghuni, dan tagihan dalam satu tempat.</h2>
        <p class="mt-3 mb-0" style="color:#bbf7d0;max-width:44ch">Pantau kamar terisi, buat tagihan bulanan otomatis, dan verifikasi pembayaran tanpa catatan manual.</p>
    </div>
    <div class="auth-form">
        <div>
            <h3 class="fw-bold mb-1">Masuk</h3>
            <p class="text-muted mb-4">Gunakan akun GreenStay Anda.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <x-field name="email" label="Email" type="email" required autofocus />
                <x-field name="password" label="Kata sandi" type="password" required />
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-primary w-100 py-2" type="submit">Masuk</button>
            </form>

            <p class="text-center text-muted mt-4 mb-0">Penghuni baru? <a href="{{ route('register') }}">Daftar akun</a></p>
        </div>
    </div>
</div>
</body>
</html>
