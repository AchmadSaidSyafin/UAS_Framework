@extends('layouts.app')
@section('title', $lease->exists ? 'Edit Masa Sewa' : 'Masa Sewa Baru')
@section('content')
<div class="card" style="max-width:760px">
    <div class="card-body p-4">
        <form method="POST" action="{{ $lease->exists ? route('leases.update', $lease) : route('leases.store') }}">
            @csrf @if ($lease->exists) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label" for="user_id">Penghuni <span class="text-danger">*</span></label>
                @if ($lease->exists)
                    <input type="text" class="form-control" value="{{ $lease->user->name }}" disabled>
                @else
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option value="">Pilih penghuni</option>
                        @foreach ($tenants as $t)<option value="{{ $t->id }}" @selected(old('user_id') == $t->id)>{{ $t->name }} ({{ $t->email }})</option>@endforeach
                    </select>
                    @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @endif
            </div>
            <div class="mb-3">
                <label class="form-label" for="room_id">Kamar <span class="text-danger">*</span></label>
                <select name="room_id" id="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                    <option value="">Pilih kamar</option>
                    @foreach ($rooms as $r)
                        <option value="{{ $r->id }}" data-price="{{ $r->price }}" @selected(old('room_id', $lease->room_id) == $r->id)>
                            {{ $r->property->name }} – {{ $r->number }} ({{ $r->status }})
                        </option>
                    @endforeach
                </select>
                @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-md-6"><x-field name="start_date" label="Tanggal mulai" type="date" :value="$lease->start_date?->format('Y-m-d')" required /></div>
                <div class="col-md-6"><x-field name="end_date" label="Tanggal berakhir" type="date" :value="$lease->end_date?->format('Y-m-d')" required /></div>
            </div>
            <x-field name="monthly_price" label="Harga sewa bulanan (Rp)" type="number" min="0" :value="$lease->monthly_price" required />

            @if ($lease->exists)
                <div class="mb-3">
                    <label class="form-label" for="status">Status masa sewa</label>
                    <select name="status" id="status" class="form-select">
                        @foreach (['aktif' => 'Aktif', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('status', $lease->status) === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Status kamar otomatis menjadi Kosong saat tidak ada masa sewa aktif.</div>
                </div>
            @endif

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('leases.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('room_id').addEventListener('change', function () {
    var price = this.selectedOptions[0]?.dataset.price, f = document.getElementById('monthly_price');
    if (price && f && !f.value) f.value = price;
});
</script>
@endpush
