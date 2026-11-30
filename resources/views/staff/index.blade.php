@extends('layouts.app')
@section('title', 'Akun Pengelola')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email…">
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('staff.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Tambah pengelola</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($staff as $s)
                <tr><td>{{ $s->name }}</td><td>{{ $s->email }}</td><td>{{ $s->phone ?? '-' }}</td>
                    <td><x-status :value="$s->is_active ? 'aktif' : 'dibatalkan'" /></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('staff.edit', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('staff.destroy', $s) }}" class="d-inline" data-confirm="Hapus akun pengelola ini?">
                            @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td></tr>
            @empty
                <tr><td colspan="5"><x-empty icon="bi-person-gear" text="Belum ada akun pengelola." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-transparent">{{ $staff->links() }}</div>
</div>
@endsection
