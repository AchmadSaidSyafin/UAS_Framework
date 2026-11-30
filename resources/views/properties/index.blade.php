@extends('layouts.app')
@section('title', 'Data Properti')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau alamat…">
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('properties.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah properti</a>
    @endif
</div>

<div class="row g-3">
    @forelse ($properties as $p)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                @if ($p->photo)
                    <img src="{{ asset('storage/'.$p->photo) }}" class="thumb-lg" alt="{{ $p->name }}">
                @else
                    <div class="thumb-lg placeholder-img"><i class="bi bi-buildings"></i></div>
                @endif
                <div class="card-body">
                    <h5 class="mb-1">{{ $p->name }}</h5>
                    <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $p->address }}</p>
                    @if ($p->phone)<p class="small mb-2"><i class="bi bi-telephone me-1"></i>{{ $p->phone }}</p>@endif
                    <p class="small">{{ \Illuminate\Support\Str::limit($p->description, 110) }}</p>
                    <span class="amenity-chip"><i class="bi bi-door-open"></i>{{ $p->rooms_count }} kamar</span>
                </div>
                @if (auth()->user()->isAdmin())
                    <div class="card-footer bg-transparent d-flex gap-2">
                        <a href="{{ route('properties.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                        <form method="POST" action="{{ route('properties.destroy', $p) }}" data-confirm="Hapus properti ini?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><x-empty icon="bi-buildings" text="Belum ada properti." /></div></div>
    @endforelse
</div>
<div class="mt-3">{{ $properties->links() }}</div>
@endsection
