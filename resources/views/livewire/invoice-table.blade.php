<div>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <input type="search" wire:model.live.debounce.300ms="search" class="form-control" style="width:240px" placeholder="Cari penghuni / no. invoice…">
        <select wire:model.live="month" class="form-select" style="width:150px">
            <option value="">Semua bulan</option>
            @foreach (App\Support\Format::MONTHS as $n => $name)<option value="{{ $n }}">{{ $name }}</option>@endforeach
        </select>
        <select wire:model.live="year" class="form-select" style="width:120px">
            <option value="">Semua tahun</option>
            @foreach ($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
        </select>
        <select wire:model.live="status" class="form-select" style="width:190px">
            <option value="">Semua status</option>
            <option value="belum_dibayar">Belum Dibayar</option>
            <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
            <option value="lunas">Lunas</option>
            <option value="terlambat">Terlambat</option>
        </select>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>No. Invoice</th><th>Penghuni</th><th>Kamar</th><th>Periode</th><th>Nominal</th><th>Jatuh tempo</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse ($invoices as $i)
                    <tr wire:key="inv-{{ $i->id }}">
                        <td><a href="{{ route('invoices.show', $i) }}">{{ $i->number }}</a></td>
                        <td>{{ $i->lease->user->name }}</td>
                        <td>{{ $i->lease->room->number }}</td>
                        <td>{{ $i->periodLabel() }}</td>
                        <td>@rupiah($i->amount)</td>
                        <td>{{ $i->due_date->format('d M Y') }}</td>
                        <td><x-status :value="$i->status" /></td>
                        <td class="text-end"><a href="{{ route('invoices.show', $i) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="8"><x-empty icon="bi-receipt" text="Tidak ada tagihan yang cocok." /></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-transparent">{{ $invoices->links() }}</div>
    </div>
</div>
