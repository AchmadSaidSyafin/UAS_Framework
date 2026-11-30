<div>
    <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
        <div class="d-flex flex-wrap gap-2">
            <input type="search" wire:model.live.debounce.300ms="search" class="form-control" style="width:240px" placeholder="Cari nama, email, telepon…">
            <select wire:model.live="roomId" class="form-select" style="width:220px">
                <option value="">Semua kamar</option>
                @foreach ($rooms as $r)<option value="{{ $r->id }}">{{ $r->property->name }} – {{ $r->number }}</option>@endforeach
            </select>
        </div>
        <a href="{{ route('tenants.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Tambah penghuni</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Nama</th><th>Kontak</th><th>Kamar</th><th>Masa sewa</th><th>Akun</th><th></th></tr></thead>
                <tbody>
                @forelse ($tenants as $t)
                    <tr wire:key="tenant-{{ $t->id }}">
                        <td><a href="{{ route('tenants.show', $t) }}" class="fw-semibold text-decoration-none">{{ $t->name }}</a>
                            <br><small class="text-muted">{{ ucfirst($t->gender ?? '-') }}</small></td>
                        <td>{{ $t->email }}<br><small class="text-muted">{{ $t->phone }}</small></td>
                        <td>@if ($t->activeLease) {{ $t->activeLease->room->property->name }} – {{ $t->activeLease->room->number }} @else <span class="text-muted">-</span> @endif</td>
                        <td>@if ($t->activeLease) {{ $t->activeLease->start_date->format('d M Y') }} – {{ $t->activeLease->end_date->format('d M Y') }} @else <span class="text-muted">-</span> @endif</td>
                        <td><x-status :value="$t->is_active ? 'aktif' : 'dibatalkan'" /></td>
                        <td class="text-nowrap text-end">
                            <a href="{{ route('tenants.edit', $t) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('tenants.destroy', $t) }}" class="d-inline" data-confirm="Hapus data penghuni ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty icon="bi-people" text="Tidak ada penghuni yang cocok." /></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-transparent">{{ $tenants->links() }}</div>
    </div>
</div>
