<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') – GreenStay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/greenstay.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php $u = auth()->user(); @endphp
<div class="gs-overlay" id="gsOverlay"></div>

<aside class="gs-sidebar" id="gsSidebar">
    <a href="{{ route('dashboard') }}" class="gs-brand">
        <span class="gs-brand-icon"><i class="bi bi-house-heart-fill"></i></span>
        <span class="gs-brand-name">GreenStay<small>Sistem Manajemen Kos</small></span>
    </a>

    @php
        if ($u->isStaff()) {
            $menu = [
                ['Dashboard', 'dashboard', 'bi-speedometer2', 'dashboard'],
                ['Data Properti', 'properties.index', 'bi-buildings', 'properties.*'],
                ['Data Kamar', 'rooms.index', 'bi-door-open', 'rooms.*'],
                ['Fasilitas', 'amenities.index', 'bi-stars', 'amenities.*'],
                ['Data Penghuni', 'tenants.index', 'bi-people', 'tenants.*'],
                ['Masa Sewa', 'leases.index', 'bi-file-earmark-text', 'leases.*'],
                ['Tagihan', 'invoices.index', 'bi-receipt', 'invoices.*'],
                ['Pembayaran', 'payments.index', 'bi-cash-coin', 'payments.*'],
                ['Laporan Keuangan', 'reports.index', 'bi-graph-up-arrow', 'reports.*'],
            ];
            if ($u->isAdmin()) {
                $menu[] = ['Akun Pengelola', 'staff.index', 'bi-person-gear', 'staff.*'];
            }
            $menu[] = ['Pengaturan Akun', 'account.edit', 'bi-gear', 'account.*'];
        } else {
            $menu = [
                ['Dashboard', 'dashboard', 'bi-speedometer2', 'dashboard'],
                ['Informasi Kamar', 'tenant.room', 'bi-door-open', 'tenant.room'],
                ['Tagihan Saya', 'tenant.invoices', 'bi-receipt', 'tenant.invoices*'],
                ['Pembayaran', 'tenant.pay', 'bi-cash-coin', 'tenant.pay*'],
                ['Riwayat Pembayaran', 'tenant.history', 'bi-clock-history', 'tenant.history'],
                ['Profil', 'account.edit', 'bi-person-circle', 'account.*'],
            ];
        }
    @endphp

    <ul class="gs-nav">
        @foreach ($menu as [$label, $route, $icon, $pattern])
            <li><a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">
                <i class="bi {{ $icon }}"></i>{{ $label }}</a></li>
        @endforeach
        <li class="gs-nav-divider"></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit"><i class="bi bi-box-arrow-left"></i>Logout</button>
            </form>
        </li>
    </ul>
</aside>

<div class="gs-main">
    <header class="gs-topbar">
        <button class="btn btn-light d-lg-none" id="gsToggle" aria-label="Buka menu"><i class="bi bi-list fs-5"></i></button>
        <h1>@yield('title', 'Dashboard')</h1>
        <div class="d-flex align-items-center gap-2">
            <div class="text-end d-none d-sm-block">
                <div class="fw-semibold small">{{ $u->name }}</div>
                <div class="text-muted" style="font-size:.75rem">{{ $u->roleLabel() }}</div>
            </div>
            <div class="gs-avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
        </div>
    </header>

    <main class="gs-content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/greenstay.js') }}"></script>
@stack('scripts')
</body>
</html>
