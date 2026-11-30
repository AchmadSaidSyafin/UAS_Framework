<div>
    <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
        <div class="d-flex flex-wrap gap-2">
            <input type="search" wire:model.live.debounce.300ms="search" class="form-control" style="width:220px" placeholder="Cari nomor / tipe…">
            <select wire:model.live="propertyId" class="form-select" style="width:200px">
                <option value="">Semua properti</option>
                @foreach ($properties as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
            </select>
            <select wire:model.live="status" class="form-select" style="width:160px">
                <option value="">Semua status</option>
                <option value="kosong">Kosong</option>
                <option value="terisi">Terisi</option>
            </select>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('rooms.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah kamar</a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Kamar</th><th>Properti</th><th>Tipe</th><th>Harga / bulan</th><th>Fasilitas</th><th>Penghuni</th><th>Status</th>
                    @if (auth()->user()->isAdmin())<th></th>@endif</tr></thead>
                <tbody>
                @forelse ($rooms as $r)
                    <tr wire:key="room-{{ $r->id }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($r->photo)<img src="{{ asset('storage/'.$r->photo) }}" class="thumb" alt="">
                                @else<div class="thumb placeholder-img"><i class="bi bi-door-open"></i></div>@endif
                                <div><strong>{{ $r->number }}</strong><br><small class="text-muted">{{ $r->size }} · {{ $r->capacity }} orang</small></div>
                            </div>
                        </td>
                        <td>{{ $r->property->name }}</td>
                        <td>{{ $r->type }}</td>
                        <td>@rupiah($r->price)</td>
                        <td style="max-width:260px">
                            @foreach ($r->amenities as $a)<span class="amenity-chip me-1 mb-1"><i class="bi {{ $a->icon }}"></i>{{ $a->name }}</span>@endforeach
                        </td>
                        <td>{{ $r->activeLease?->user?->name ?? '-' }}</td>
                        <td><x-status :value="$r->status" /></td>
                        @if (auth()->user()->isAdmin())
                        <td class="text-nowrap">
                            <a href="{{ route('rooms.edit', $r) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('rooms.destroy', $r) }}" class="d-inline" data-confirm="Hapus kamar ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="8"><x-empty icon="bi-door-open" text="Tidak ada kamar yang cocok." /></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-transparent">{{ $rooms->links() }}</div>
    </div>
</div>
