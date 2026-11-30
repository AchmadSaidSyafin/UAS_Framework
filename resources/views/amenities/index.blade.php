@extends('layouts.app')
@section('title', 'Fasilitas')
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Tambah fasilitas</div>
            <div class="card-body">
                <form method="POST" action="{{ route('amenities.store') }}">
                    @csrf
                    <x-field name="name" label="Nama fasilitas" required placeholder="Contoh: Water heater" />
                    <x-field name="icon" label="Ikon Bootstrap" placeholder="bi-wifi" hint="Opsional. Lihat daftar ikon di icons.getbootstrap.com" />
                    <button class="btn btn-primary w-100">Tambah</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <form method="GET" class="d-flex gap-2">
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari fasilitas…">
                    <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Fasilitas</th><th>Dipakai di</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($amenities as $a)
                        <tr>
                            <td><i class="bi {{ $a->icon }} me-2 text-success"></i>{{ $a->name }}</td>
                            <td>{{ $a->rooms_count }} kamar</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('amenities.edit', $a) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('amenities.destroy', $a) }}" class="d-inline" data-confirm="Hapus fasilitas ini dari semua kamar?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><x-empty icon="bi-stars" text="Belum ada fasilitas." /></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
