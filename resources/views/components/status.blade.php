@props(['value'])
@php
    $map = [
        'kosong' => ['success', 'Kosong'], 'terisi' => ['danger', 'Terisi'],
        'aktif' => ['success', 'Aktif'], 'selesai' => ['secondary', 'Selesai'], 'dibatalkan' => ['danger', 'Dibatalkan'],
        'belum_dibayar' => ['warning', 'Belum Dibayar'], 'menunggu_verifikasi' => ['info', 'Menunggu Verifikasi'],
        'lunas' => ['success', 'Lunas'], 'terlambat' => ['danger', 'Terlambat'],
        'menunggu' => ['info', 'Menunggu Verifikasi'], 'diterima' => ['success', 'Diterima'], 'ditolak' => ['danger', 'Ditolak'],
    ];
    [$color, $label] = $map[$value] ?? ['secondary', ucfirst((string) $value)];
@endphp
<span class="badge-gs badge-{{ $color }}">{{ $label }}</span>
